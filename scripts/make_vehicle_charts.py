"""Build charts for the Sri Lanka vehicle import dataset.

Run from repo root:  python scripts/make_vehicle_charts.py
Outputs PNGs into charts/vehicles/.
"""
from pathlib import Path

import matplotlib.pyplot as plt
import pandas as pd

ROOT = Path(__file__).resolve().parents[1]
DATA = ROOT / "data" / "vehicles"
OUT = ROOT / "charts" / "vehicles"
OUT.mkdir(parents=True, exist_ok=True)

# Palette: validated default categorical order (dataviz reference palette)
BLUE, ORANGE, AQUA, YELLOW = "#257de0", "#f47230", "#00b894", "#f2a600"
INK, INK2, GRID = "#191919", "#666666", "#e6e6e6"
SOURCE_NOTE = "Sources: CBSL, Sri Lanka Customs, JB Securities, press reports. See data/vehicles/*.csv"

plt.rcParams.update({
    "font.family": "DejaVu Sans",
    "font.size": 10,
    "axes.edgecolor": GRID,
    "axes.labelcolor": INK2,
    "axes.titlecolor": INK,
    "axes.titlesize": 12,
    "axes.titleweight": "bold",
    "axes.titlelocation": "left",
    "xtick.color": INK2,
    "ytick.color": INK2,
    "axes.grid": True,
    "grid.color": GRID,
    "grid.linewidth": 0.8,
    "axes.spines.top": False,
    "axes.spines.right": False,
    "legend.frameon": False,
    "figure.dpi": 150,
})


def finish(fig, name, note=SOURCE_NOTE):
    fig.text(0.01, 0.01, note, fontsize=7, color=INK2)
    fig.tight_layout(rect=(0, 0.04, 1, 1))
    fig.savefig(OUT / name, bbox_inches="tight", facecolor="white")
    plt.close(fig)
    print("wrote", OUT / name)


def label_bars(ax, bars, fmt):
    for b in bars:
        v = b.get_height()
        ax.annotate(fmt(v), (b.get_x() + b.get_width() / 2, v), xytext=(0, 3),
                    textcoords="offset points", ha="center", fontsize=9, color=INK)


# 1. Annual overview: two separate panels (no dual axis)
fig, (a1, a2) = plt.subplots(1, 2, figsize=(10, 4))
yrs = ["2024", "2025", "2026\n(Jan-Sep)"]
usd = [0, 2047, 1871]
b = a1.bar(yrs, usd, color=BLUE, width=0.55)
label_bars(a1, b[1:], lambda v: f"${v/1000:.2f} bn")
a1.annotate("Private imports\nbanned", (0, 40), ha="center", fontsize=8, color=INK2)
a1.set_title("Spent on vehicle imports (USD mn)")
a1.grid(axis="x", visible=False)
tax_yrs = ["2024", "2025", "2026\n(Jan-Jun)"]
tax = [50, 904, 512.5]
b = a2.bar(tax_yrs, tax, color=ORANGE, width=0.55)
label_bars(a2, b, lambda v: f"Rs {v:,.0f} bn")
a2.set_title("Tax collected on vehicle imports (LKR bn)")
a2.grid(axis="x", visible=False)
finish(fig, "01_annual_overview.png")

# 2. Cumulative USD spend, 2025 vs 2026
exp = pd.read_csv(DATA / "vehicle_import_expenditure_usd.csv")
m25 = exp[(exp.year == 2025) & (exp.metric == "monthly")].sort_values("month")
cum25 = m25.value_usd_mn.cumsum()
# rescale 2025 first prints to the final annual total so the line ends at 2047
cum25 = cum25 * (2047 / cum25.iloc[-1])
cum26 = pd.Series({1: 224, 2: 418, 5: 1071, 6: 1254, 7: 1495, 8: 1683, 9: 1871})
fig, ax = plt.subplots(figsize=(9, 4.5))
ax.plot(m25.month, cum25, color=BLUE, lw=2, marker="o", ms=4, label="2025")
ax.plot(cum26.index, cum26.values, color=ORANGE, lw=2, marker="o", ms=5, label="2026")
ax.axvline(5.5, color=INK2, lw=1, ls="--")
ax.text(5.6, 1900, "50% customs-duty\nsurcharge from 15 May 2026", fontsize=8, color=INK2, va="top")
ax.text(12.1, cum25.iloc[-1], "2025: $2.05 bn", color=INK, fontsize=9, va="center")
ax.text(9.15, 1871, "2026 YTD: $1.87 bn", color=INK, fontsize=9, va="center")
ax.set_xticks(range(1, 13), ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"])
ax.set_xlim(0.7, 13.8)
ax.set_ylabel("USD mn, cumulative")
ax.set_title("Cumulative vehicle import bill: 2026 is running ahead of 2025")
ax.legend(loc="upper left")
finish(fig, "02_cumulative_usd_2025_vs_2026.png",
       SOURCE_NOTE + "  2025 monthly first prints scaled to final annual total; 2026 Mar/Apr not split.")

# 3. Cumulative vehicle tax revenue
tax_df = pd.read_csv(DATA / "vehicle_tax_revenue_lkr.csv", parse_dates=["as_of"])
y25 = tax_df[(tax_df.year == 2025)]
d26 = pd.DataFrame({"as_of": pd.to_datetime(["2026-01-31", "2026-02-28", "2026-03-31", "2026-04-30", "2026-06-30"]),
                    "cum": [91, 166, 243, 327, 512.547]})
fig, ax = plt.subplots(figsize=(9, 4.5))
ax.plot(y25.as_of.dt.dayofyear, y25.value_lkr_bn, color=BLUE, lw=2, marker="o", ms=4, label="2025")
ax.plot(d26.as_of.dt.dayofyear, d26.cum, color=ORANGE, lw=2, marker="o", ms=5, label="2026")
ax.text(367, 904, "Rs 904 bn", fontsize=9, va="center")
ax.text(183, 540, "H1 2026: Rs 512.5 bn", fontsize=9, ha="center")
ax.set_xticks([1, 91, 182, 274, 365], ["Jan", "Apr", "Jul", "Oct", "Dec"])
ax.set_ylabel("LKR bn, cumulative")
ax.set_title("Cumulative tax collected on vehicle imports")
ax.legend(loc="upper left")
finish(fig, "03_cumulative_vehicle_tax.png")

# 4. Vehicle share of Customs revenue, Jan-Apr 2026
months = ["Jan", "Feb", "Mar", "Apr"]
veh = [91, 75, 77, 84]
total = [235, 215, 231.9, 242.9]
other = [t - v for t, v in zip(total, veh)]
fig, ax = plt.subplots(figsize=(8, 4.2))
ax.bar(months, veh, color=ORANGE, width=0.55, label="Vehicle imports")
ax.bar(months, other, bottom=[v + 1.5 for v in veh], color=BLUE, width=0.55, label="All other imports")
for i, (v, t) in enumerate(zip(veh, total)):
    ax.text(i, v / 2, f"{v/t:.0%}", ha="center", color="white", fontsize=9, weight="bold")
ax.set_ylabel("LKR bn")
ax.set_title("Vehicles are ~1/3 of Sri Lanka Customs revenue (2026)")
ax.grid(axis="x", visible=False)
ax.set_ylim(0, 300)
ax.legend(loc="upper left", ncol=2)
finish(fig, "04_vehicle_share_of_customs_2026.png")

# 5. Powertrain: excise share vs unit share
fig, (a1, a2) = plt.subplots(1, 2, figsize=(10, 3.8), sharey=True)
pts = ["EV", "Hybrid", "ICE"]
cols = [AQUA, BLUE, ORANGE]
exc = [22.9, 160.3, 274.7]
units = [12507, 33768, 78792]
b = a1.barh(pts, exc, color=cols, height=0.55)
for bar, v, s in zip(b, exc, [5, 35, 60]):
    a1.text(v + 4, bar.get_y() + bar.get_height() / 2, f"Rs {v:.0f} bn ({s}%)", va="center", fontsize=9)
a1.set_xlim(0, 360)
a1.set_title("Excise duty collected, 2025 (LKR bn)")
a1.grid(axis="y", visible=False)
b = a2.barh(pts, units, color=cols, height=0.55)
for bar, v, s in zip(b, units, [10, 27, 63]):
    a2.text(v + 1200, bar.get_y() + bar.get_height() / 2, f"{v:,} ({s}%)", va="center", fontsize=9)
a2.set_xlim(0, 105000)
a2.set_title("Passenger vehicles registered since Feb 2025")
a2.grid(axis="y", visible=False)
finish(fig, "05_powertrain_excise_vs_units.png",
       "Source: JB Securities (via Hiru News, Jul 2026). Rupee and unit values derived from reported shares.")

# 6. Hybrid vs EV monthly registrations
reg = pd.read_csv(DATA / "monthly_registrations.csv")
r = reg[reg.month >= "2026-02"]
labels = pd.to_datetime(r.month).dt.strftime("%b %y")
fig, ax = plt.subplots(figsize=(9, 4.2))
ax.plot(labels, r.ev_registrations_all_categories, color=AQUA, lw=2, marker="o", ms=6, label="EV (all categories, incl. e-bikes)")
ax.plot(labels, r.hybrid_registrations, color=BLUE, lw=2, marker="o", ms=6, label="Hybrid")
ax.set_ylabel("Registrations per month")
ax.set_title("EVs now out-register hybrids roughly 3 to 1 (2026)")
ax.set_ylim(0, 10000)
ax.legend(loc="upper right")
finish(fig, "06_hybrid_vs_ev_registrations_2026.png", "Source: JB Securities monthly registration summaries (DMT data).")

# 7. Tax per unit by category
cat = pd.read_csv(DATA / "vehicle_tax_by_category_2025.csv").sort_values("tax_per_unit_lkr_mn")
fig, ax = plt.subplots(figsize=(8.5, 3.8))
b = ax.barh(cat.category, cat.tax_per_unit_lkr_mn, color=BLUE, height=0.55)
for bar, v, n in zip(b, cat.tax_per_unit_lkr_mn, cat.units):
    ax.text(v + 0.1, bar.get_y() + bar.get_height() / 2, f"Rs {v:.2f} mn  ({n:,} units)", va="center", fontsize=9)
ax.set_xlim(0, 11.5)
ax.set_xlabel("Average tax per vehicle, LKR mn")
ax.set_title("Average tax per imported vehicle, Jan to 14 Oct 2025")
ax.grid(axis="y", visible=False)
finish(fig, "07_tax_per_vehicle_by_category_2025.png",
       "Source: Sri Lanka Customs to Committee on Ways and Means (Nov 2025). Per-unit = tax / units.")
