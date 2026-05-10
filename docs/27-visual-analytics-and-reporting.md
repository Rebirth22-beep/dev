# 27 - Visual Analytics and Reporting

This document plans visual graphs, KPI cards, statistical summaries, and analytical report aids for Al-Ghani ERP.

The goal is to make reports easier to understand without weakening accounting, stock, or permission correctness.

## 1. What Motion Means

Motion is the React animation library imported from `motion/react`.

This is the Motion library from `https://motion.dev/`.

Many developers still know this library as Framer Motion, but the production plan should call it Motion for React.

It is used for interface movement, not for business calculations.

Good uses:

- Opening and closing modals.
- Fading a page in after route change.
- Expanding a filter panel.
- Showing a drawer.
- Making a button press feel clear.
- Animating a short loading skeleton.

Bad uses:

- Animating posted financial values in a way that makes numbers hard to read.
- Delaying invoice entry, table navigation, or report filtering.
- Hiding errors behind animations.
- Adding decorative movement to serious accounting screens.
- Using animation in print or PDF output.

Project rule:

- Use Motion only through shared wrappers such as `AnimatedPage`, `FadeIn`, `AnimatedList`, `Modal`, `Drawer`, and `Button`.
- Keep presets in `frontend/src/utils/animations.js`.
- Respect reduced-motion preference.
- Motion must help orientation and must not slow down daily work.

## 2. Visual Analytics Goal

Reports should support three levels of reading:

1. Summary cards show the most important numbers.
2. Charts show patterns, comparisons, and risk areas.
3. Tables show the exact source records and totals.

The table and backend totals remain the source of truth.

Charts are visual aids. They must always be connected to the same backend filters as the table.

## 3. Recommended Visualization Stack

R1 standard:

- Use Recharts for normal dashboard and report charts.
- Use shared `ChartCard` and report visual components.
- Keep charts simple, readable, and print-friendly.

R4 to R7 advanced analytics:

- Add Apache ECharts for advanced BI pages where Recharts is not enough.
- Use ECharts for heatmaps, large datasets, treemaps, advanced drilldowns, and high-density analytical views.
- Load advanced chart libraries only on analytics pages with code splitting.

Optional future custom visualization:

- Use D3 only when a chart is too custom for Recharts or ECharts.
- Do not use D3 as the default chart layer because it is lower-level and harder for beginners.

Avoid:

- Do not use animated 3D charts for ERP reporting.
- Do not use chart colors that hide meaning.
- Do not make charts replace tables, exports, or print reports.

## 4. Frontend File Plan

Shared chart components:

```text
frontend/src/components/charts/
|-- ChartCard.jsx
|-- KpiStatCard.jsx
|-- TrendLineChart.jsx
|-- ComparisonBarChart.jsx
|-- CategoryDonutChart.jsx
|-- AgingBucketChart.jsx
|-- StockMovementChart.jsx
|-- CashFlowChart.jsx
|-- ReportVisualToolbar.jsx
|-- ChartEmptyState.jsx
|-- ChartErrorState.jsx
`-- chartTheme.js
```

Report visual files:

```text
frontend/src/pages/reports/
|-- VisualAnalyticsPage.jsx
|-- components/
|   |-- ReportVisualSection.jsx
|   |-- ReportChartGrid.jsx
|   |-- ReportDrilldownDrawer.jsx
|   `-- ReportInsightList.jsx
|-- hooks/
|   |-- useReportVisuals.js
|   `-- useAnalyticsDrilldown.js
`-- utils/
    |-- chartFormatters.js
    `-- chartExportHelpers.js
```

Dashboard visual files:

```text
frontend/src/pages/dashboard/components/
|-- SalesTrendChart.jsx
|-- PurchaseTrendChart.jsx
|-- ReceivablePayableChart.jsx
|-- StockRiskChart.jsx
`-- CashPositionChart.jsx
```

## 5. Route Plan

R1 routes:

```text
/dashboard
/reports
/reports/analytics
```

R2 to R7 routes:

```text
/reports/analytics/sales
/reports/analytics/purchases
/reports/analytics/stock
/reports/analytics/parties
/reports/analytics/workers
/reports/analytics/financial
/reports/analytics/custom
```

Rules:

- `/reports` remains the report catalog and table-first report hub.
- `/reports/analytics` shows visual summaries and chart-based exploration.
- Every analytics view must provide a path back to the exact report table.
- Financial analytics require `reports.financial`.

## 6. API Contract Plan

Core endpoints:

```text
GET /api/v1/analytics/dashboard
GET /api/v1/reports/{report}/visuals
GET /api/v1/reports/{report}/drilldown
```

Future advanced endpoints:

```text
GET /api/v1/analytics/sales
GET /api/v1/analytics/purchases
GET /api/v1/analytics/stock
GET /api/v1/analytics/parties
GET /api/v1/analytics/workers
GET /api/v1/analytics/financial
```

Standard visual response:

```json
{
  "success": true,
  "data": {
    "report_id": "sales_register",
    "filters": {
      "from_date": "2026-01-01",
      "to_date": "2026-01-31"
    },
    "generated_at": "2026-01-31T12:00:00Z",
    "summary_cards": [
      {
        "id": "total_sales",
        "label": "Total Sales",
        "value_paisas": 12500000,
        "format": "money"
      }
    ],
    "charts": [
      {
        "id": "sales_trend",
        "type": "line",
        "title": "Sales Trend",
        "x_axis": "date",
        "y_axis": "sales_paisas",
        "series": [
          {
            "name": "Sales",
            "points": [
              { "x": "2026-01-01", "y": 500000 }
            ]
          }
        ]
      }
    ]
  },
  "message": "Report visuals loaded.",
  "meta": {}
}
```

Rules:

- Money values from the API use paisas.
- The frontend formats rupees only at the display edge.
- Chart filters must match report table filters.
- Backend returns chart-ready data; frontend must not invent financial totals.
- Drilldown links must include report id, filters, and row context.

## 7. Backend File Plan

```text
backend/app/Http/Controllers/Api/V1/
|-- AnalyticsController.php
`-- ReportVisualizationController.php

backend/app/Services/Reports/
|-- ReportVisualizationService.php
|-- AnalyticsQueryService.php
|-- SalesAnalyticsService.php
|-- PurchaseAnalyticsService.php
|-- StockAnalyticsService.php
|-- PartyAnalyticsService.php
|-- WorkerAnalyticsService.php
`-- FinancialAnalyticsService.php

backend/app/Resources/Reports/
|-- ReportVisualResource.php
|-- ReportChartResource.php
`-- ReportSummaryCardResource.php

backend/app/Http/Requests/Reports/
|-- ReportVisualRequest.php
`-- ReportDrilldownRequest.php
```

Backend rules:

- Analytics services reuse report filters and report query rules.
- Analytics queries must respect permissions.
- Financial analytics must never expose blocked ledger data.
- Expensive analytics use cache or queued jobs.
- Exported visual reports must record the filters used.

## 8. Chart Types By Report

Dashboard:

- KPI cards for sales, purchases, receivables, payables, cash, bank, and stock alerts.
- Sales trend line.
- Purchase trend line.
- Receivable versus payable bar chart.
- Stock risk chart.

Sales reports:

- Daily or monthly sales trend.
- Top customers by sales.
- Top products by quantity and amount.
- Payment method split.
- Discount and tax summary where tax is enabled.
- Margin trend later when cost data is reliable.

Purchase reports:

- Daily or monthly purchase trend.
- Top suppliers.
- Purchase quantity by product.
- Payable aging visual.
- Tax summary where tax is enabled.

Stock reports:

- Low-stock bar chart.
- Fast-moving and slow-moving product charts.
- Batch age chart.
- Stock movement in/out trend.
- Stock valuation summary.
- Future warehouse heatmap after multi-warehouse support exists.

Party reports:

- Receivable aging buckets.
- Payable aging buckets.
- Top debtors.
- Top creditors.
- Party balance movement over time.

Worker reports:

- Attendance trend.
- Wage cost trend.
- Worker payment summary.
- Monthly salary versus paid comparison.

Financial reports:

- Profit and loss trend.
- Expense category chart.
- Cash and bank movement.
- Balance sheet composition.
- Trial balance debit and credit comparison.

Operations and reliability reports:

- Backup success trend.
- Export job status counts.
- Readiness check pass/fail summary.
- Failed health check history.

## 9. Visual Design Rules

- Use restrained business colors from design tokens.
- Do not rely on color alone; include labels, legends, and tooltips.
- Use tabular numbers for chart labels and summary values.
- Avoid chart overload. One visual should answer one question.
- Prefer line charts for trends.
- Prefer bar charts for comparisons.
- Prefer aging bucket bars for receivables/payables.
- Use donut charts only for small category sets.
- Avoid pie/donut charts when there are many categories.
- Use clear no-data and permission-denied states.

## 10. Accessibility Rules

- Every chart must have a readable title.
- Every chart must provide a short text summary.
- Tooltips must not be the only way to understand the chart.
- Keyboard users must be able to reach drilldown actions.
- Reduced-motion users must not receive animated chart entry effects.
- Printed visual reports must include labels and table totals.

## 11. Performance Rules

- Backend should aggregate data in PostgreSQL.
- Add indexes for report date, party, product, status, fiscal year, and posted state.
- Limit chart points by period or aggregation.
- Use daily, weekly, monthly, or fiscal-period grouping instead of returning every transaction when not needed.
- Cache common dashboard analytics for short periods.
- Queue very large visual exports.
- Lazy-load advanced chart libraries.

## 12. Print And Export Rules

- Every visual report export must include filters.
- Every visual report export must include generated timestamp.
- Every visual report export must include the same backend totals as the table report.
- PDF exports can include chart images, but must also include table or summary totals.
- CSV and Excel exports should export data, not chart pictures.
- Print CSS must make charts readable in grayscale where possible.

## 13. Release Mapping

R1:

- Dashboard KPI cards and simple trend charts.
- Report summary cards.
- Report table remains the main report surface.
- Sales, purchase, stock, party, worker, and financial reports have at least one useful visual aid where practical.

R2:

- Saved visual filters.
- User chart visibility preferences.
- Custom report headers for printed visual reports.

R3:

- Optional plan-aware analytics if monetization mode is enabled.
- Billing analytics for the software operator kept separate from customer ERP data.

R4:

- Branch, warehouse, approval, and audit analytics.
- More drilldowns.

R5:

- Export history analytics.
- Reliability and readiness visual reports.
- Reproducible report evidence.

R6:

- Report builder supports approved chart blocks.
- Custom fields can be included in approved chart datasets.

R7:

- Multi-company, multi-currency, tax-region, branch, warehouse, and consolidation analytics.
- Advanced BI dashboards.

## 14. Acceptance Checklist

- Motion usage is limited to shared wrappers.
- Report visuals use the same filters as report tables.
- Backend owns report totals and chart aggregations.
- Money values are stored and transported as paisas until UI formatting.
- Every chart has loading, empty, error, permission-denied, and no-data states.
- Every chart can be traced to a table report or drilldown.
- Financial visuals require financial report permission.
- Large visual reports use caching or background jobs.
- Visual reports can print or export without losing filter context.
- Tests cover chart rendering, filters, permissions, and export behavior.

## 15. Production Analytics Governance

Visual analytics must help decisions without creating a second version of business truth.

Required rules:

- Every chart must document its source report, filters, permission, grouping, and backend endpoint.
- Financial, stock, tax, and worker khata visuals must reconcile to the matching table report.
- Dashboard summaries must show the selected date/fiscal-year context.
- Cached analytics must include cache keys based on tenant/company, fiscal year, filters, role permissions, and date range where applicable.
- Stale cached data must be acceptable for dashboards only; posting screens and official exports must use authoritative current data.
- Drilldowns must open the exact report context behind the chart point.
- Exports must include enough metadata for a customer to understand what they printed later.
- Advanced BI libraries may be added only when Recharts cannot meet a proven requirement.
- Analytics telemetry must measure performance and usage only, not expose customer financial data.

## 16. Official References

- Motion for React: https://motion.dev/docs/react
- Recharts: https://recharts.github.io/en-US/
- Apache ECharts: https://echarts.apache.org/en/index.html
- D3: https://d3js.org/what-is-d3
