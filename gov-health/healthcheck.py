#!/usr/bin/env python3
"""Health checker for Sri Lankan government (.gov.lk) websites.

For each domain in domains.csv, fetch https://www.<domain> and, if that fails,
https://<domain> (one request per URL per run). Records HTTP status, timing,
redirect target, page title, size, TLS certificate info (when a direct,
un-intercepted TLS connection is possible) and an `app_error` flag for
database / application error signatures in the page body.

Usage:
    python3 healthcheck.py                     # check all domains, write results/
    python3 healthcheck.py --report            # ... and build results/report.md + PNG
    python3 healthcheck.py --only pucsl.gov.lk --only cbsl.gov.lk
    python3 healthcheck.py --inspect pucsl.gov.lk   # homepage + up to 3 internal pages

Dependencies: Python 3.9+, requests (matplotlib only for the report).
"""
from __future__ import annotations

import argparse
import concurrent.futures as cf
import csv
import datetime as dt
import html
import json
import os
import re
import socket
import ssl
import sys
import time
from pathlib import Path
from urllib.parse import urljoin, urlparse

import requests

HERE = Path(__file__).resolve().parent
DEFAULT_DOMAINS = HERE / "domains.csv"
RESULTS_DIR = HERE / "results"

USER_AGENT = "SL-gov-healthcheck/0.1 (research; contact via repo)"
TIMEOUT = 20  # seconds, connect + read
SLOW_MS = 5000
CONCURRENCY = 8
MAX_BODY = 2 * 1024 * 1024  # read at most 2 MB of body per page

# Body signatures that suggest a database / application / gateway error.
# (label, regex) -- matched case-insensitively against page text with
# <script>/<style> blocks removed, to limit false positives from JS code.
APP_ERROR_SIGNATURES = [
    ("database connection", r"database connection"),
    ("Error establishing a database connection", r"error establishing a database connection"),
    ("SQLSTATE", r"SQLSTATE\[?"),
    ("mysqli", r"mysqli(_|::|\b)"),
    ("PDOException", r"PDOException"),
    ("Connection refused", r"connection refused"),
    ("Fatal error", r"fatal error\s*:"),
    ("Service Unavailable", r"service (temporarily )?unavailable"),
    ("502 Bad Gateway", r"502 bad gateway"),
    ("504 Gateway", r"504 gateway"),
    ("Internal Server Error", r"internal server error"),
    ("ORA-", r"\bORA-\d{5}"),
    ("Too many connections", r"too many connections"),
    ("Under maintenance", r"under maintenance|maintenance mode"),
]
_SIG_RE = [(label, re.compile(rx, re.I)) for label, rx in APP_ERROR_SIGNATURES]

# A TLS issuer matching this means the "direct" connection was transparently
# intercepted by an egress gateway, so the real site certificate is not visible.
INTERCEPT_ISSUER_RE = re.compile(r"egress gateway|anthropic|mitmproxy|zscaler|netskope", re.I)

PROXY_BLOCK_RE = re.compile(r"\b(403|407)\b|forbidden|proxy authentication", re.I)

FIELDS = [
    "timestamp_utc", "domain", "name", "sector", "status", "reason",
    "url_tried", "final_url", "http_status", "response_ms", "redirects",
    "ip", "dns_ok", "tls_ok", "cert_expiry", "cert_days_left", "cert_issuer",
    "title", "content_length", "server", "app_error", "app_error_matches",
    "attempts", "error",
]


# --------------------------------------------------------------------------- helpers

def utcnow() -> dt.datetime:
    return dt.datetime.now(dt.timezone.utc)


def load_domains(path: Path) -> list[dict]:
    with open(path, newline="", encoding="utf-8") as f:
        rows = [r for r in csv.DictReader(f) if r.get("domain", "").strip()]
    for r in rows:
        r["domain"] = r["domain"].strip().lower()
    return rows


def visible_text(body: str) -> str:
    body = re.sub(r"(?is)<(script|style|noscript)\b.*?</\1>", " ", body)
    return body


def find_app_errors(body: str) -> list[str]:
    text = visible_text(body)
    return [label for label, rx in _SIG_RE if rx.search(text)]


def extract_title(body: str) -> str:
    m = re.search(r"(?is)<title[^>]*>(.*?)</title>", body)
    if not m:
        return ""
    return re.sub(r"\s+", " ", html.unescape(m.group(1))).strip()[:200]


def dns_lookup(host: str) -> bool | None:
    """True/False if DNS resolves; None if resolution itself is unavailable."""
    try:
        socket.getaddrinfo(host, 443, proto=socket.IPPROTO_TCP)
        return True
    except socket.gaierror as e:
        if e.errno in (socket.EAI_NONAME, getattr(socket, "EAI_NODATA", -5)):
            return False
        return None
    except Exception:
        return None


def is_proxy_block(exc: Exception) -> bool:
    if not isinstance(exc, requests.exceptions.ProxyError):
        return False
    return bool(PROXY_BLOCK_RE.search(str(exc)))


def short_error(exc: Exception) -> str:
    s = f"{type(exc).__name__}: {exc}"
    s = re.sub(r"\s+", " ", s)
    return s[:300]


# --------------------------------------------------------------------------- TLS

def direct_cert(host: str, timeout: float = 10) -> dict:
    """Open a direct TLS connection and read the peer certificate."""
    ctx = ssl.create_default_context()
    out = {"tls_ok": None, "cert_expiry": "", "cert_days_left": "", "cert_issuer": ""}
    try:
        with socket.create_connection((host, 443), timeout=timeout) as sock:
            with ctx.wrap_socket(sock, server_hostname=host) as tls:
                cert = tls.getpeercert()
    except ssl.SSLCertVerificationError as e:
        out.update(tls_ok=False, cert_issuer=f"verify failed: {e.verify_message}")
        return out
    except Exception as e:  # direct connections may simply not be possible
        out.update(tls_ok=None, cert_issuer=f"n/a ({type(e).__name__})")
        return out
    issuer = ", ".join(f"{k}={v}" for rdn in cert.get("issuer", ()) for k, v in rdn)
    if INTERCEPT_ISSUER_RE.search(issuer):
        out.update(tls_ok=None, cert_expiry="n/a via proxy", cert_days_left="",
                   cert_issuer="n/a via proxy (TLS intercepted by egress gateway)")
        return out
    not_after = dt.datetime.fromtimestamp(ssl.cert_time_to_seconds(cert["notAfter"]), dt.timezone.utc)
    out.update(tls_ok=True, cert_expiry=not_after.date().isoformat(),
               cert_days_left=(not_after - utcnow()).days, cert_issuer=issuer[:150])
    return out


def direct_tls_available(probe_host: str = "www.cbsl.gov.lk") -> tuple[bool, str]:
    """Decide once per run whether direct TLS cert inspection is meaningful."""
    info = direct_cert(probe_host, timeout=8)
    if info["tls_ok"] is True:
        return True, "direct TLS works"
    return False, info["cert_issuer"] or "direct TLS unavailable"


# --------------------------------------------------------------------------- fetch

def make_session() -> requests.Session:
    s = requests.Session()
    s.headers.update({
        "User-Agent": USER_AGENT,
        "Accept": "text/html,application/xhtml+xml;q=0.9,*/*;q=0.5",
        "Accept-Language": "en,si;q=0.8,ta;q=0.7",
    })
    s.max_redirects = 10
    return s


def fetch(session: requests.Session, url: str) -> dict:
    """One GET of `url`. Returns a dict of raw observations (never raises)."""
    rec = {"url": url}
    t0 = time.monotonic()
    try:
        with session.get(url, timeout=TIMEOUT, allow_redirects=True, stream=True) as r:
            chunks, size = [], 0
            for chunk in r.iter_content(65536):
                chunks.append(chunk)
                size += len(chunk)
                if size >= MAX_BODY:
                    break
            raw = b"".join(chunks)
            elapsed = (time.monotonic() - t0) * 1000
            enc = r.encoding or "utf-8"
            if enc.lower() == "iso-8859-1" and b"charset" not in r.headers.get("content-type", "").encode():
                enc = "utf-8"  # requests' default guess for text/html is usually wrong
            body = raw.decode(enc, errors="replace")
            cl = r.headers.get("Content-Length")
            rec.update(
                ok=True, final_url=r.url, http_status=r.status_code,
                response_ms=round(elapsed), redirects=len(r.history),
                content_length=int(cl) if cl and cl.isdigit() else size,
                server=r.headers.get("Server", ""), body=body,
                content_type=r.headers.get("Content-Type", ""),
            )
    except Exception as e:  # noqa: BLE001 -- record every failure
        rec.update(ok=False, response_ms=round((time.monotonic() - t0) * 1000),
                   error=short_error(e), blocked=is_proxy_block(e),
                   ssl_error=isinstance(e, requests.exceptions.SSLError),
                   timeout=isinstance(e, requests.exceptions.Timeout))
    return rec


TLS_DETAIL_RE = re.compile(
    r"certificate has expired|self-signed certificate(?: in certificate chain)?|Hostname mismatch"
    r"|key too weak|unable to get local issuer certificate|handshake failure|unsupported protocol"
    r"|wrong version number", re.I)


def classify(rec: dict) -> tuple[str, str]:
    if not rec.get("ok"):
        err = rec.get("error", "")
        if rec.get("blocked"):
            return "blocked_by_sandbox_proxy", "proxy refused CONNECT"
        if rec.get("timeout"):
            return "down", "timeout"
        if rec.get("ssl_error"):
            m = TLS_DETAIL_RE.search(err)
            return "down", f"TLS error: {m.group(0).lower() if m else 'other'}"
        if "Connection reset by peer" in err:
            return "down", "connection reset by peer"
        if "Name or service not known" in err or "NameResolutionError" in err:
            return "down", "DNS resolution failed"
        if "Connection refused" in err:
            return "down", "connection refused"
        return "down", "connection error"
    code = rec["http_status"]
    if code >= 500:
        return "degraded", f"HTTP {code}"
    if rec.get("app_error"):
        return "degraded", "app error signature in body: " + rec.get("app_error_matches", "")
    if code in (401, 403, 409, 429):
        return "degraded", f"HTTP {code} (possibly WAF/bot filtering of this client)"
    if code >= 400:
        return "degraded", f"HTTP {code}"
    if rec["response_ms"] > SLOW_MS:
        return "slow", f">{SLOW_MS // 1000}s"
    return "up", "ok"


def check_domain(row: dict, tls_direct: bool) -> dict:
    domain = row["domain"]
    session = make_session()
    candidates = [f"https://www.{domain}", f"https://{domain}"]
    attempts, rec = [], None
    dns_ok, ip = None, ""
    for url in candidates:
        host = urlparse(url).hostname
        d = dns_lookup(host)
        if d is False:
            attempts.append(f"{url} -> NXDOMAIN")
            dns_ok = dns_ok or False
            continue
        if d is True:
            dns_ok = True
            try:
                ip = socket.gethostbyname(host)
            except Exception:
                ip = ""
        rec = fetch(session, url)
        attempts.append(f"{url} -> {rec.get('http_status') or rec.get('error', '')[:80]}")
        if rec.get("ok") or rec.get("blocked"):
            break  # success, or proxy refusal: do not retry
    if rec is None:
        rec = {"url": candidates[-1], "ok": False, "response_ms": 0,
               "error": "DNS: no such host (www and bare)"}

    if rec.get("ok"):
        body = rec.pop("body", "")
        matches = find_app_errors(body)
        rec["app_error"] = bool(matches)
        rec["app_error_matches"] = "; ".join(matches)
        rec["title"] = extract_title(body)
    status, reason = classify(rec)
    if rec.get("error", "").startswith("DNS"):
        reason = "DNS NXDOMAIN"

    tls = {"tls_ok": "", "cert_expiry": "", "cert_days_left": "", "cert_issuer": ""}
    if status != "blocked_by_sandbox_proxy":
        if tls_direct and rec.get("ok"):
            host = urlparse(rec.get("final_url") or rec["url"]).hostname
            if urlparse(rec.get("final_url", "")).scheme == "https":
                tls = direct_cert(host)
        else:
            # Through the proxy we only know whether the proxied HTTPS request verified.
            # (The egress gateway passes upstream certificate failures through as
            # verification errors, so tls_ok=False here reflects the real site.)
            tls = {"tls_ok": (False if rec.get("ssl_error") else (True if rec.get("ok") else "")),
                   "cert_expiry": "n/a via proxy", "cert_days_left": "",
                   "cert_issuer": "n/a via proxy"}
        if not tls_direct and rec.get("ok") and urlparse(rec["final_url"]).scheme != "https":
            tls["tls_ok"] = False
            reason += "; redirected to plain http"

    return {
        "timestamp_utc": utcnow().strftime("%Y-%m-%dT%H:%M:%SZ"),
        "domain": domain, "name": row.get("name", ""), "sector": row.get("sector", ""),
        "status": status, "reason": reason,
        "url_tried": rec["url"], "final_url": rec.get("final_url", ""),
        "http_status": rec.get("http_status", ""), "response_ms": rec.get("response_ms", ""),
        "redirects": rec.get("redirects", ""), "ip": ip, "dns_ok": "" if dns_ok is None else dns_ok,
        **tls,
        "title": rec.get("title", ""), "content_length": rec.get("content_length", ""),
        "server": rec.get("server", ""),
        "app_error": rec.get("app_error", ""), "app_error_matches": rec.get("app_error_matches", ""),
        "attempts": " | ".join(attempts), "error": rec.get("error", ""),
    }


# --------------------------------------------------------------------------- inspect

def inspect(domain: str, max_pages: int = 3) -> dict:
    """Detailed look at one site: homepage + up to `max_pages` same-site links."""
    session = make_session()
    home = None
    for url in (f"https://www.{domain}", f"https://{domain}"):
        home = fetch(session, url)
        if home.get("ok") or home.get("blocked"):
            break
    pages = []

    def summarise(rec):
        body = rec.pop("body", "") if rec.get("ok") else ""
        matches = find_app_errors(body) if body else []
        snippet = ""
        if matches:
            text = re.sub(r"<[^>]+>", " ", visible_text(body))
            text = re.sub(r"\s+", " ", html.unescape(text))
            for label, rx in _SIG_RE:
                m = rx.search(text)
                if m:
                    snippet = text[max(0, m.start() - 150): m.end() + 150]
                    break
        return {
            "url": rec["url"], "final_url": rec.get("final_url", ""),
            "http_status": rec.get("http_status", ""), "response_ms": rec.get("response_ms"),
            "title": extract_title(body), "content_length": rec.get("content_length", ""),
            "server": rec.get("server", ""), "app_error_matches": matches,
            "error_snippet": snippet, "error": rec.get("error", ""),
        }, body

    s, body = summarise(home)
    pages.append(s)
    if home.get("ok"):
        base = home["final_url"]
        host = urlparse(base).hostname
        links = []
        for href in re.findall(r'(?i)<a\s[^>]*href=["\']([^"\'#]+)["\']', body):
            u = urljoin(base, href.strip())
            p = urlparse(u)
            if p.scheme != "https" or p.hostname != host:
                continue
            if re.search(r"\.(pdf|jpe?g|png|gif|docx?|xlsx?|zip|mp4)$", p.path, re.I):
                continue
            u = u.split("#")[0]
            if u.rstrip("/") == base.rstrip("/") or u in links:
                continue
            links.append(u)
        for u in links[:max_pages]:
            time.sleep(1)  # be gentle
            rec = fetch(session, u)
            pages.append(summarise(rec)[0])
    return {"domain": domain, "timestamp_utc": utcnow().strftime("%Y-%m-%dT%H:%M:%SZ"),
            "pages": pages,
            "db_error_visible": any(p["app_error_matches"] for p in pages)}


# --------------------------------------------------------------------------- output

def write_outputs(results: list[dict], meta: dict) -> tuple[Path, Path]:
    RESULTS_DIR.mkdir(parents=True, exist_ok=True)
    stamp = utcnow().strftime("%Y%m%d_%H%M")
    csv_path = RESULTS_DIR / f"healthcheck_{stamp}.csv"
    json_path = RESULTS_DIR / f"healthcheck_{stamp}.json"
    with open(csv_path, "w", newline="", encoding="utf-8") as f:
        w = csv.DictWriter(f, fieldnames=FIELDS)
        w.writeheader()
        w.writerows(results)
    payload = {"meta": meta, "results": results}
    for p in (json_path, RESULTS_DIR / "latest.json"):
        with open(p, "w", encoding="utf-8") as f:
            json.dump(payload, f, indent=2, ensure_ascii=False)
    return csv_path, json_path


def print_summary(results: list[dict]) -> None:
    order = {"down": 0, "degraded": 1, "blocked_by_sandbox_proxy": 2, "slow": 3, "up": 4}
    rows = sorted(results, key=lambda r: (order.get(r["status"], 9), r["domain"]))
    print(f"\n{'domain':32} {'status':25} {'http':>4} {'ms':>7}  reason")
    print("-" * 100)
    for r in rows:
        print(f"{r['domain'][:32]:32} {r['status']:25} {str(r['http_status']):>4} "
              f"{str(r['response_ms']):>7}  {r['reason'][:40]}")
    counts: dict[str, int] = {}
    for r in results:
        counts[r["status"]] = counts.get(r["status"], 0) + 1
    print("-" * 100)
    print("Totals: " + ", ".join(f"{k}={v}" for k, v in sorted(counts.items())) + f" (n={len(results)})")


def main(argv=None) -> int:
    global TIMEOUT
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("--domains", type=Path, default=DEFAULT_DOMAINS)
    ap.add_argument("--only", action="append", help="check only this domain (repeatable)")
    ap.add_argument("--concurrency", type=int, default=CONCURRENCY)
    ap.add_argument("--timeout", type=int, default=TIMEOUT)
    ap.add_argument("--tls-direct", choices=["auto", "on", "off"], default="auto",
                    help="inspect certificates over a direct TLS socket (auto: probe first)")
    ap.add_argument("--report", action="store_true", help="also build results/report.md and PNG")
    ap.add_argument("--inspect", metavar="DOMAIN", help="detailed check of one domain (homepage + 3 internal pages)")
    args = ap.parse_args(argv)
    TIMEOUT = args.timeout

    if args.inspect:
        res = inspect(args.inspect.lower())
        RESULTS_DIR.mkdir(parents=True, exist_ok=True)
        out = RESULTS_DIR / f"inspect_{args.inspect.replace('.', '_')}_{utcnow():%Y%m%d_%H%M}.json"
        out.write_text(json.dumps(res, indent=2, ensure_ascii=False), encoding="utf-8")
        for p in res["pages"]:
            print(f"{p['http_status']!s:>4} {p['response_ms']!s:>6}ms  {p['final_url'] or p['url']}")
            print(f"      title: {p['title']!r}  app_errors: {p['app_error_matches'] or '-'}")
            if p["error"]:
                print(f"      error: {p['error']}")
            if p["error_snippet"]:
                print(f"      snippet: ...{p['error_snippet']}...")
        print(f"DB/app error visible: {res['db_error_visible']}  -> {out}")
        return 0

    rows = load_domains(args.domains)
    if args.only:
        wanted = {d.lower() for d in args.only}
        rows = [r for r in rows if r["domain"] in wanted] or [{"domain": d} for d in wanted]

    if args.tls_direct == "auto":
        tls_direct, why = direct_tls_available()
    else:
        tls_direct, why = args.tls_direct == "on", f"forced {args.tls_direct}"
    print(f"Checking {len(rows)} domains (concurrency={args.concurrency}, timeout={TIMEOUT}s); "
          f"direct TLS cert check: {tls_direct} ({why})", file=sys.stderr)

    started = utcnow()
    results = []
    with cf.ThreadPoolExecutor(max_workers=args.concurrency) as ex:
        futs = {ex.submit(check_domain, r, tls_direct): r for r in rows}
        for i, fut in enumerate(cf.as_completed(futs), 1):
            r = fut.result()
            results.append(r)
            print(f"[{i}/{len(rows)}] {r['domain']}: {r['status']} ({r['reason']})", file=sys.stderr)
    results.sort(key=lambda r: r["domain"])

    meta = {
        "started_utc": started.strftime("%Y-%m-%dT%H:%M:%SZ"),
        "finished_utc": utcnow().strftime("%Y-%m-%dT%H:%M:%SZ"),
        "user_agent": USER_AGENT, "timeout_s": TIMEOUT, "slow_threshold_ms": SLOW_MS,
        "concurrency": args.concurrency, "direct_tls_check": tls_direct, "direct_tls_note": why,
        "via_proxy": bool(os.environ.get("HTTPS_PROXY") or os.environ.get("https_proxy")),
        "vantage_point": os.environ.get("HEALTHCHECK_VANTAGE", "unspecified"),
    }
    csv_path, json_path = write_outputs(results, meta)
    print_summary(results)
    print(f"\nWrote {csv_path.relative_to(HERE)}, {json_path.relative_to(HERE)}, results/latest.json")

    if args.report:
        import report
        report.main([str(RESULTS_DIR / "latest.json")])
    return 0


if __name__ == "__main__":
    sys.exit(main())
