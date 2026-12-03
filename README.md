# Sri Lanka Economy Data

A starting dataset for analysing Sri Lanka's economy. Every number has a source URL in its CSV row.

**Module 1: vehicle imports (2024 to 2026)**, compiled on 3 Dec 2026.
**Module 2: `.gov.lk` site health check** is in [`gov-health/`](gov-health/).

## Vehicle imports: key findings

| | 2024 | 2025 | 2026 (latest) |
|---|---|---|---|
| FX spent on vehicle imports | n/a (private imports banned) | **USD 2,047 mn** (USD 1.6 bn personal) | **USD 1,871 mn** Jan to Sep |
| Tax collected on vehicle imports | ~Rs 50 bn | **Rs 904 bn** (~18% of all tax revenue) | **Rs 512.5 bn** Jan to Jun |
| Total Sri Lanka Customs revenue | Rs 1,535 bn | Rs 2,551 bn | Rs 2,104.6 bn to 29 Sep |

- 2025's import bill was the third-highest on record, after 2015 (USD 2.12 bn) and 2018 (USD 2.09 bn).
- 2026 is running ahead of 2025 year to date, even though a **50% surcharge on customs import duty** has applied since 15 May 2026. The surcharge was extended to 31 Dec 2026.
- Vehicles bring in about **one-third of Customs revenue** each month in 2026.
- **By powertrain (2025 excise, ~Rs 458 bn):** ICE paid 60%, hybrids 35% and EVs 5%. Of passenger vehicles registered since Feb 2025, 63% are ICE, 27% hybrid and 10% EV.
- In 2026, EV registrations (all categories) run at about 3x hybrid registrations each month.
- Average tax per imported car was about **Rs 8.55 mn** (Jan to mid-Oct 2025).

![Annual overview](charts/vehicles/01_annual_overview.png)
![Cumulative USD](charts/vehicles/02_cumulative_usd_2025_vs_2026.png)
![Cumulative tax](charts/vehicles/03_cumulative_vehicle_tax.png)
![Customs share](charts/vehicles/04_vehicle_share_of_customs_2026.png)
![Powertrain](charts/vehicles/05_powertrain_excise_vs_units.png)
![Hybrid vs EV](charts/vehicles/06_hybrid_vs_ev_registrations_2026.png)
![Tax per vehicle](charts/vehicles/07_tax_per_vehicle_by_category_2025.png)

## Files

| File | Contents |
|---|---|
| `data/vehicles/vehicle_import_expenditure_usd.csv` | CBSL monthly and annual vehicle import spending (USD mn) |
| `data/vehicles/vehicle_tax_revenue_lkr.csv` | Customs vehicle tax: 2025 YTD milestones, 2026 monthly, annual totals |
| `data/vehicles/customs_total_revenue_lkr.csv` | Total Customs revenue vs target, 2023 to 2026 |
| `data/vehicles/powertrain_breakdown.csv` | ICE / hybrid / EV excise shares and unit counts |
| `data/vehicles/monthly_registrations.csv` | Monthly total, hybrid and EV registrations (JB Securities / DMT) |
| `data/vehicles/vehicle_tax_by_category_2025.csv` | Units and tax by vehicle category, Jan to 14 Oct 2025 |
| `data/vehicles/vehicle_tax_regime.csv` | Tax rules: customs duty, surcharge, excise basis, luxury tax, VAT/SSCL |
| `scripts/make_vehicle_charts.py` | Regenerates every chart in `charts/vehicles/` |

```bash
pip install pandas matplotlib
python scripts/make_vehicle_charts.py
```

## Caveats

- **Revisions.** CBSL revises monthly figures. The 2025 monthly first prints add up to more than the final annual USD 2,047 mn. The `status` column marks each value as `first_print`, `revised` or `derived`.
- **2024 USD value is missing.** No separate CBSL vehicle line was found for the ban year.
- **Powertrain tax split covers excise only.** Customs duty, VAT, SSCL and luxury tax are not published by fuel type. Rupee and unit values per powertrain are derived from reported percentages.
- **EV counts.** "All categories" EV counts include e-motorcycles and e-three-wheelers.
- **Mostly secondary sources.** Many figures come from press reports of Customs or CBSL statements. Primary releases are linked where available.

## Next datasets to add (suggestions)

CBSL external sector bulletins (trade, remittances, tourism, reserves), monthly fiscal data from the Treasury, CCPI/NCPI inflation, the exchange rate, and DMT registration tables.
