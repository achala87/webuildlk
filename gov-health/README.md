# gov-health: Sri Lanka .gov.lk website health checker

This tool checks whether key Sri Lankan government websites are up. It was started after
pucsl.gov.lk (Public Utilities Commission of Sri Lanka) showed database connection errors
and stopped responding. It runs a repeatable homepage check across about 100 `.gov.lk` sites.

## Files

| File | Purpose |
|---|---|
| `domains.csv` | Seed list: `domain,name,sector`. All entries resolved in DNS when the list was built (Dec 2026). |
| `healthcheck.py` | Runs the checks and writes `results/healthcheck_<YYYYMMDD_HHMM>.csv/.json` and `results/latest.json`. |
| `report.py` | Builds `results/report.md` and `results/response_times.png` from a results JSON. |
| `github-actions-example.yml` | Example daily workflow that runs the check and commits the results. |
| `results/` | Output from each run, including `inspect_*.json` detail checks. |

## What it checks

For each domain it requests `https://www.<domain>`. If that fails, it requests
`https://<domain>`. It makes one GET per URL per run, follows redirects, waits up to 20 s,
and runs 8 checks at a time. The User-Agent is `SL-gov-healthcheck/0.1 (research; contact via repo)`.

Each result records:

- UTC timestamp, the URL tried, the final URL after redirects, the HTTP status and the redirect count
- response time in ms (time to fetch the full homepage, capped at 2 MB), content length, the `Server` header and the page `<title>`
- resolved IP and whether DNS worked
- TLS: `tls_ok`, plus certificate expiry date, days left and issuer. Certificate details need a direct
  TLS connection. If the connection is intercepted by an egress proxy, these fields say `n/a via proxy`.
- `app_error` and `app_error_matches`: database or application error text found in the page, ignoring
  `<script>`/`<style>` blocks. The patterns are: database connection, *Error establishing a database
  connection*, SQLSTATE, mysqli, PDOException, Connection refused, `Fatal error:`, Service Unavailable,
  502 Bad Gateway, 504 Gateway, Internal Server Error, `ORA-nnnnn`, Too many connections, Under maintenance.

Each site gets one status:

| Status | Meaning |
|---|---|
| `up` | 2xx/3xx, no error text, response under 5 s |
| `slow` | Like `up`, but took more than 5 s |
| `degraded` | 5xx, 4xx (403/409/429 are marked as *possibly WAF/bot filtering*), or 2xx with error text in the page |
| `down` | Timeout, connection reset or refused, DNS failure, or TLS failure (expired, self-signed, wrong hostname, weak key) |
| `blocked_by_sandbox_proxy` | The local egress proxy refused the CONNECT (403/407). This is not a site failure, and the host is not retried. |

## How to run

```bash
pip install requests matplotlib          # add --break-system-packages on Debian/Ubuntu system Python
cd gov-health
python3 healthcheck.py --report          # full run, then report.md and PNG
python3 healthcheck.py --only pucsl.gov.lk --only cbsl.gov.lk
python3 healthcheck.py --inspect pucsl.gov.lk   # homepage plus up to 3 same-site internal pages
python3 report.py results/healthcheck_20261203_0427.json   # rebuild the report from an older run
```

Options: `--concurrency N`, `--timeout S`, `--domains other.csv`, `--tls-direct auto|on|off`.
In `auto` mode the script first tries a direct TLS connection to a known host. It reads
certificate details only if that connection is not intercepted by a gateway. Set
`HEALTHCHECK_VANTAGE=colombo-office` (or similar) to record where the run came from.

## Scheduling

cron (daily at 06:47 Sri Lanka time on a machine set to Asia/Colombo):

```cron
47 6 * * * cd /path/to/repo/gov-health && HEALTHCHECK_VANTAGE=colombo /usr/bin/python3 healthcheck.py --report >> results/cron.log 2>&1
```

GitHub Actions: copy `github-actions-example.yml` to `.github/workflows/gov-health.yml`. It runs
daily, can also be started by hand, and commits `gov-health/results/`. GitHub-hosted runners are
outside Sri Lanka, so use a self-hosted runner in Sri Lanka for the most meaningful results.

## Limitations

- **Single vantage point.** The first run came from a cloud sandbox outside Sri Lanka, through an HTTPS
  egress proxy. Sites that drop foreign or cloud traffic show as `down` even if they work for local users.
  In the first run, 26 of the 29 "connection reset" failures were on one network, 43.224.0.0/16.
  That points to a shared hosting platform or filter, not 26 separate outages. Check them from a
  Sri Lankan connection before drawing conclusions.
- **HTTPS on port 443 only.** Plain `http://` is not tried. Sites that only serve HTTP will show as down.
- **Homepage only.** A working homepage does not mean back-end services work: search, e-services,
  payment, and pages that use the database may still fail. Use `--inspect` for a slightly deeper look.
  It never crawls beyond 3 internal links.
- **Certificate details through the proxy.** Real expiry dates cannot be read when the gateway
  re-terminates TLS, so the "expiring in under 30 days" section is empty in sandboxed runs. Hard
  certificate failures (expired, wrong hostname, self-signed, weak key) still come through as TLS errors.
- **Error text matching is a heuristic.** It can flag a page that merely contains a phrase such as
  "service unavailable", and it misses errors shown in other languages or as images.
- **Snapshot, not uptime.** One run is one sample. Use scheduled runs to measure availability over time.
- 403/409 answers (such as cbsl.gov.lk) may be a WAF challenging this client, not an outage. The tool
  does not try to get around them.
- `domains.csv` is not complete. Some well-known agencies do not use a `.gov.lk` host (for example
  slbfe.lk, icta.lk, cea.lk, ceb.lk, slpa.lk, boi.lk, cse.lk, parliament.lk), so they are not in the list.
  `mof.gov.lk`, `slbfe.gov.lk` and `ictaa.gov.lk` did not resolve in DNS. The Ministry of Finance
  site is `treasury.gov.lk`.
