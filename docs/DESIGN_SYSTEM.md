# Design System

## 🎨 Colour Palette (observed)

| Role | HEX | Frequency (approx.) | Example component |
|------|-----|---------------------|-------------------|
| Primary Text / Dark background | `#1e293b` | Very high (used in headings, table headers, KPI values) | `<h1>` in `pdf-individual.blade.php` |
| Secondary Text / Muted | `#64748b` | High (sub‑headings, paragraph text) | `<p>` in `pdf-individual.blade.php` |
| Gray UI / Borders | `#e2e8f0` | High (table borders, card outlines) | `.kpi-card` border |
| Light background (row hover) | `#f8fafc` | Medium (table row hover, alternating rows) | `<tr>` in `metricas_table.blade.php` |
| Divider / muted line | `#f1f5f9` | Medium (section dividers) | `<div>` wrappers in tables |
| Success (KPIs positive) | `#16a34a` | Medium (KPI colour logic) | Inline style in `metricas_table.blade.php` |
| Warning (KPIs neutral) | `#d97706` | Low (tardanza colour) | `.status-tardanza` |
| Error (KPIs negative) | `#dc2626` | Medium (KPI colour logic) | Inline style in `metricas_table.blade.php` |
| Badge – Positive | `#dcfce7` (bg) / `#15803d` (text) | Low | `.badge-active` |
| Badge – Warning | `#fef9c3` / `#92400e` | Low | `.badge-inactive` |
| Badge – Negative | `#fee2e2` / `#b91c1c` | Low | `.badge-docente` |
| Accent – Primary (from style guide) | `hsl(210, 60%, 55%)` | – | Buttons, links |
| Accent – Secondary | `hsl(210, 40%, 70%)` | – | UI accents |

## 🧩 Component Patterns (detected)

| Component | Selector / Class | Primary use | Frequency |
|-----------|------------------|-------------|-----------|
| KPI Card | `.kpi-card` | Shows a single metric (value + label) on dashboards and PDF reports | High (used in `pdf-individual.blade.php`, `pdf-individual` view) |
| Table | `<table>` with classes `.metricas_table`, `.comparison-table`, `.history-table` | Tabular data for metrics, comparisons, history | High |
| Badge | `.badge-active`, `.badge-inactive`, `.badge-docente`, `.badge-auxiliar` | Small coloured labels for status | Medium |
| Button / Link styled as button | `<a>` with inline styles (border, background) | Action links in tables | Low |
| Modal | *(no explicit `.modal` class found – modal pattern is not present)* | – | – |
| Navbar / Sidebar | *(no explicit classes found – navigation is built with Blade includes, not a reusable component)* | – | – |
| Form Input | `<input>` / `<select>` – not directly styled in Blade (styles are likely in Tailwind config) | – | – |

## 📊 Charts (detected libraries)

| Library | Files where loaded | Typical usage |
|--------|-------------------|---------------|
| ApexCharts | `dashboard/tesis.blade.php`, `dashboard/individual.blade.php`, `dashboard/ficha-tecnica-pdf.blade.php` (script tags) | Radar, line & bar charts for KPI comparisons |
| Chart.js | Same files (script tags) plus `chartjs-plugin-datalabels` | Bar / line charts, often with data labels |

### Chart colour conventions
- Positive KPI values use the **success green** `#16a34a`.
- Negative KPI values use the **error red** `#dc2626`.
- Neutral / warning values use the **amber** `#d97706`.
- Backgrounds for chart containers are typically light (`#f8fafc` or `#f0f9ff`).

## 🔧 UI Conventions (derived from code)
- **Hover rows**: background changes to `#f8fafc` on `<tr>` mouseover.
- **Sortable table headers**: use `cursor:pointer` and a sort icon (`↕`).
- **KPI colour logic** is computed inline in Blade (`$bg` / `$tc` variables) based on percentage thresholds.
- **Status labels** (`puntual`, `tardanza`, `falta`) are coloured directly via inline `style="color: ..."`.
- **Badge colours** follow a consistent bg/text pair per status.

> **Note**: All rules above are directly observed in the source; no additional conventions were invented.
