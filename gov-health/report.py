#!/usr/bin/env python3
"""Build results/report.md and results/response_times.png from a healthcheck JSON.

Usage:
    python3 report.py                       # uses results/latest.json
    python3 report.py results/healthcheck_20261203_0900.json
"""
from __future__ import annotations

import json
import sys
from pathlib import Path

HERE = Path(__file__).resolve().parent
RESULTS_DIR = HERE / "results"

STATUS_ORDER = ["up", "slow", "degraded", "down", "blocked_by_sandbox_proxy"]
STATUS_COLORS = {
    "up": "#2e7d32",
    "slow": "#f9a825",
    "degraded": "#e65100",
    "down": "#c62828",
    "blocked_by_sandbox_proxy": "#9e9e9e",
}


def make_chart(results: list[dict], out: Path, slow_ms: int) -> None:
    import matplotlib
    matplotlib.use("Agg")
    import matplotlib.pyplot as plt
    from matplotlib.patches import Patch

    rows = sorted(results, key=lambda r: (r["response_ms"] or 0))
    labels = [r["domain"] for r in rows]
    vals = [(r["response_ms"] or 0) / 1000 for r in rows]
    colors = [STATUS_COLORS.get(r["status"], "#000") for r in rows]

    h = max(6, 0.17 * len(rows) + 1.5)
    fig, ax = plt.subplots(figsize=(10, h))
    ax.barh(range(len(rows)), vals, color=colors, height=0.75)
    ax.set_yticks(range(len(rows)))
    ax.set_yticklabels(labels, fontsize=6.5)
    ax.axvline(slow_ms / 1000, color="#555", ls="--", lw=0.8)
    ax.text(slow_ms / 1000, -1.2, f" slow > {slow_ms // 1000}s", fontsize=7, va="top", color="#555")
    ax.set_xlabel("Response time (s) - full homepage fetch; for down sites, time until failure")
    ax.set_title("Sri Lanka .gov.lk homepage response times by status")
    ax.spines[["top", "right"]].set_visible(False)
    ax.margins(y=0.005)
    present = [s for s in STATUS_ORDER if any(r["status"] == s for r in rows)]
    ax.legend(handles=[Patch(color=STATUS_COLORS[s], label=s) for s in present],
              loc="lower right", fontsize=8, frameon=False)
    fig.tight_layout()
    fig.savefig(out, dpi=130)
    plt.close(fig)


def md_table(rows: list[dict], cols: list[tuple[str, str]]) -> str:
    if not rows:
        return "_None._\n"
    head = "| " + " | ".join(c[1] for c in cols) + " |\n"
    sep = "|" + "|".join("---" for _ in cols) + "|\n"
    body = ""
    for r in rows:
        body += "| " + " | ".join(str(r.get(c[0], "")).replace("|", "/")[:140 if c[0] == "error" else None] for c in cols) + " |\n"
    return head + sep + body


def build_report(data: dict, png_name: str) -> str:
    meta, results = data["meta"], data["results"]
    counts = {s: 0 for s in STATUS_ORDER}
    for r in results:
        counts[r["status"]] = counts.get(r["status"], 0) + 1

    out = ["# .gov.lk website health report\n",
           f"Run: {meta['started_utc']} to {meta['finished_utc']} (UTC); "
           f"{len(results)} domains; timeout {meta['timeout_s']}s; slow threshold "
           f"{meta['slow_threshold_ms'] / 1000:.0f}s; via proxy: {meta['via_proxy']}; "
           f"direct TLS cert check: {meta['direct_tls_check']} ({meta['direct_tls_note']}).\n",
           "Homepage-only check from a single vantage point (outside Sri Lanka). "
           "One check is a snapshot, not an uptime figure.\n",
           "## Counts by status\n",
           md_table([{"status": s, "n": n} for s, n in counts.items() if n or s in STATUS_ORDER],
                    [("status", "Status"), ("n", "Sites")]),
           f"\n![Response times]({png_name})\n"]

    problem = [r for r in results if r["status"] in ("down", "degraded")]
    out += ["\n## Down or degraded\n",
            md_table(sorted(problem, key=lambda r: (r["status"], r["domain"])),
                     [("domain", "Domain"), ("name", "Name"), ("status", "Status"),
                      ("http_status", "HTTP"), ("reason", "Reason"), ("error", "Error")])]

    reasons: dict[str, int] = {}
    for r in problem:
        key = r["reason"].split(":")[0] if r["reason"].startswith("app error") else r["reason"]
        reasons[key] = reasons.get(key, 0) + 1
    out += ["\n### Failure reasons\n",
            md_table([{"reason": k, "n": v} for k, v in sorted(reasons.items(), key=lambda x: -x[1])],
                     [("reason", "Reason"), ("n", "Sites")])]
    nets: dict[str, list[str]] = {}
    for r in results:
        if r["status"] == "down" and r.get("ip"):
            nets.setdefault(".".join(r["ip"].split(".")[:2]) + ".0.0/16", []).append(r["domain"])
    shared = {k: v for k, v in nets.items() if len(v) >= 3}
    if shared:
        out += ["\n### Down sites sharing a network\n",
                "Many failures on one network usually point to a shared hosting platform or an "
                "upstream filter (for example, one that drops connections from foreign or cloud IP "
                "ranges), rather than to many independent outages. Confirm from a Sri Lankan network.\n\n",
                md_table([{"net": k, "n": len(v), "domains": ", ".join(sorted(v))}
                          for k, v in sorted(shared.items(), key=lambda x: -len(x[1]))],
                         [("net", "Network"), ("n", "Down"), ("domains", "Domains")])]

    ok = [r for r in results if r.get("http_status") not in ("", None)]
    slowest = sorted(ok, key=lambda r: -(r["response_ms"] or 0))[:10]
    out += ["\n## Slowest responding sites (top 10)\n",
            md_table(slowest, [("domain", "Domain"), ("status", "Status"),
                               ("response_ms", "ms"), ("http_status", "HTTP"), ("title", "Title")])]

    apperr = [r for r in results if r.get("app_error") is True]
    out += ["\n## Sites with application / database error signatures\n",
            md_table(apperr, [("domain", "Domain"), ("http_status", "HTTP"),
                              ("app_error_matches", "Matched"), ("title", "Title")]),
            "\nSignature matching is a heuristic: a page that merely mentions a phrase such as "
            "\"service unavailable\" in its text will also be flagged. Check flagged pages by hand.\n"]

    certs = [r for r in results if isinstance(r.get("cert_days_left"), int) and r["cert_days_left"] < 30]
    out.append("\n## TLS certificates expiring in under 30 days\n")
    if not meta["direct_tls_check"]:
        out.append("_Not available in this run: the TLS connection was intercepted by the egress "
                   "gateway (\"n/a via proxy\"), so real site certificates could not be read. "
                   "Run from a network with direct outbound 443 to get certificate data._\n")
    else:
        out.append(md_table(sorted(certs, key=lambda r: r["cert_days_left"]),
                            [("domain", "Domain"), ("cert_expiry", "Expires"),
                             ("cert_days_left", "Days left"), ("cert_issuer", "Issuer")]))

    blocked = [r for r in results if r["status"] == "blocked_by_sandbox_proxy"]
    if blocked:
        out += ["\n## Blocked by sandbox proxy (not a site failure)\n",
                ", ".join(r["domain"] for r in blocked) + "\n"]
    return "\n".join(out)


def main(argv=None) -> int:
    argv = sys.argv[1:] if argv is None else argv
    src = Path(argv[0]) if argv else RESULTS_DIR / "latest.json"
    data = json.loads(src.read_text(encoding="utf-8"))
    png = RESULTS_DIR / "response_times.png"
    make_chart(data["results"], png, data["meta"]["slow_threshold_ms"])
    md = build_report(data, png.name)
    (RESULTS_DIR / "report.md").write_text(md, encoding="utf-8")
    print(f"Wrote {RESULTS_DIR / 'report.md'} and {png}")
    return 0


if __name__ == "__main__":
    sys.exit(main())
