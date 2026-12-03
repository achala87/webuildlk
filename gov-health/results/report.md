# .gov.lk website health report

Run: 2026-12-03T04:25:27Z to 2026-12-03T04:27:27Z (UTC); 103 domains; timeout 20s; slow threshold 5s; via proxy: True; direct TLS cert check: False (n/a via proxy (TLS intercepted by egress gateway)).

Homepage-only check from a single vantage point (outside Sri Lanka). One check is a snapshot, not an uptime figure.

## Counts by status

| Status | Sites |
|---|---|
| up | 56 |
| slow | 4 |
| degraded | 5 |
| down | 38 |
| blocked_by_sandbox_proxy | 0 |


![Response times](response_times.png)


## Down or degraded

| Domain | Name | Status | HTTP | Reason | Error |
|---|---|---|---|---|---|
| cbsl.gov.lk | Central Bank of Sri Lanka | degraded | 403 | HTTP 403 (possibly WAF/bot filtering of this client) |  |
| ciaboc.gov.lk | Commission to Investigate Allegations of Bribery or Corruption | degraded | 200 | app error signature in body: Under maintenance |  |
| elections.gov.lk | Election Commission of Sri Lanka | degraded | 404 | HTTP 404 |  |
| gsmb.gov.lk | Geological Survey and Mines Bureau | degraded | 409 | HTTP 409 (possibly WAF/bot filtering of this client) |  |
| nhrdc.gov.lk | National Human Resource Development Council | degraded | 403 | HTTP 403 (possibly WAF/bot filtering of this client) |  |
| archaeology.gov.lk | Department of Archaeology | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| attorneygeneral.gov.lk | Attorney General's Department | down |  | TLS error: self-signed certificate | SSLError: HTTPSConnectionPool(host='attorneygeneral.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLCertVerifica |
| auditorgeneral.gov.lk | Auditor General's Department | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| caa.gov.lk | Consumer Affairs Authority | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| daph.gov.lk | Department of Animal Production and Health | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| dea.gov.lk | Department of Export Agriculture | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| doc.gov.lk | Department of Commerce | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| dtet.gov.lk | Department of Technical Education and Training | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| energymin.gov.lk | Ministry of Energy | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| excise.gov.lk | Excise Department of Sri Lanka | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| forestdept.gov.lk | Forest Department | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| gic.gov.lk | Government Information Center | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| industry.gov.lk | Ministry of Industries | down |  | TLS error: certificate has expired | SSLError: HTTPSConnectionPool(host='industry.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLCertVerificationErr |
| info.gov.lk | Government information portal | down |  | TLS error: certificate has expired | SSLError: HTTPSConnectionPool(host='info.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLCertVerificationError(1 |
| labour.gov.lk | Ministry of Labour | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| lankagate.gov.lk | Lanka Gate e-services | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| lawnet.gov.lk | LawNet | down |  | TLS error: hostname mismatch | SSLError: HTTPSConnectionPool(host='lawnet.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLCertVerificationError |
| legaldraftsman.gov.lk | Legal Draftsman's Department | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| mea.gov.lk | Ministry of Foreign Affairs (legacy host) | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| meteo.gov.lk | Department of Meteorology | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| moe.gov.lk | Ministry of Education | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| mot.gov.lk | Ministry of Transport (legacy host) | down |  | TLS error: certificate has expired | SSLError: HTTPSConnectionPool(host='www.mot.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLCertVerificationErro |
| motortraffic.gov.lk | Department of Motor Traffic (alt) | down |  | TLS error: handshake failure | SSLError: HTTPSConnectionPool(host='motortraffic.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLError(1, '[SSL: |
| naosl.gov.lk | National Audit Office | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| nhda.gov.lk | National Housing Development Authority | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| nhsl.health.gov.lk | National Hospital of Sri Lanka | down |  | TLS error: key too weak | SSLError: HTTPSConnectionPool(host='nhsl.health.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLCertVerification |
| npc.gov.lk | National Police Commission | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| nwsdb.gov.lk | National Water Supply and Drainage Board | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| pensions.gov.lk | Department of Pensions | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| police.gov.lk | Sri Lanka Police | down |  | TLS error: hostname mismatch | SSLError: HTTPSConnectionPool(host='www.police.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLCertVerificationE |
| powermin.gov.lk | Ministry of Power | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| psc.gov.lk | Public Service Commission | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| pubad.gov.lk | Ministry of Public Administration | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| railway.gov.lk | Sri Lanka Railways | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| samurdhi.gov.lk | Department of Samurdhi Development | down |  | TLS error: hostname mismatch | SSLError: HTTPSConnectionPool(host='www.samurdhi.gov.lk', port=443): Max retries exceeded with url: / (Caused by SSLError(SSLCertVerificatio |
| tourismmin.gov.lk | Ministry of Tourism (legacy host) | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| tvec.gov.lk | Tertiary and Vocational Education Commission | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |
| valuationdept.gov.lk | Government Valuation Department | down |  | connection reset by peer | ConnectionError: ('Connection aborted.', ConnectionResetError(104, 'Connection reset by peer')) |


### Failure reasons

| Reason | Sites |
|---|---|
| connection reset by peer | 29 |
| TLS error: certificate has expired | 3 |
| TLS error: hostname mismatch | 3 |
| HTTP 403 (possibly WAF/bot filtering of this client) | 2 |
| TLS error: self-signed certificate | 1 |
| app error signature in body | 1 |
| HTTP 404 | 1 |
| HTTP 409 (possibly WAF/bot filtering of this client) | 1 |
| TLS error: handshake failure | 1 |
| TLS error: key too weak | 1 |


### Down sites sharing a network

Many failures on one network usually point to a shared hosting platform or an upstream filter (for example, one that drops connections from foreign or cloud IP ranges), rather than to many independent outages. Confirm from a Sri Lankan network.


| Network | Down | Domains |
|---|---|---|
| 43.224.0.0/16 | 26 | archaeology.gov.lk, auditorgeneral.gov.lk, caa.gov.lk, daph.gov.lk, dea.gov.lk, doc.gov.lk, dtet.gov.lk, excise.gov.lk, forestdept.gov.lk, gic.gov.lk, industry.gov.lk, info.gov.lk, lankagate.gov.lk, mea.gov.lk, meteo.gov.lk, mot.gov.lk, naosl.gov.lk, nhda.gov.lk, npc.gov.lk, pensions.gov.lk, psc.gov.lk, pubad.gov.lk, railway.gov.lk, samurdhi.gov.lk, tourismmin.gov.lk, valuationdept.gov.lk |


## Slowest responding sites (top 10)

| Domain | Status | ms | HTTP | Title |
|---|---|---|---|---|
| doa.gov.lk | slow | 6721 | 200 | Department of Agriculture Sri lanka |
| nsf.gov.lk | slow | 6441 | 200 | Home |
| survey.gov.lk | slow | 5492 | 200 | Survey Department of SriLanka |
| statistics.gov.lk | slow | 5019 | 200 | Department of Census and Statistics |
| pucsl.gov.lk | up | 4998 | 200 | PUCSL |
| slpost.gov.lk | up | 4821 | 200 | Department of Posts |
| dmc.gov.lk | up | 4626 | 200 | Disaster Management Centre |
| labourdept.gov.lk | up | 4316 | 200 | Department of Labour – Welcome to Department of Labour |
| rda.gov.lk | up | 4003 | 200 | Home |
| agrimin.gov.lk | up | 3770 | 200 | Ministry of Agriculture, Livestock, Land and Irrigation – Ministry of Agriculture, Livestock, Land and Irrigation |


## Sites with application / database error signatures

| Domain | HTTP | Matched | Title |
|---|---|---|---|
| ciaboc.gov.lk | 200 | Under maintenance | Under Maintenance / CIABOC |


Signature matching is a heuristic: a page that merely mentions a phrase such as "service unavailable" in its text will also be flagged. Check flagged pages by hand.


## TLS certificates expiring in under 30 days

_Not available in this run: the TLS connection was intercepted by the egress gateway ("n/a via proxy"), so real site certificates could not be read. Run from a network with direct outbound 443 to get certificate data._
