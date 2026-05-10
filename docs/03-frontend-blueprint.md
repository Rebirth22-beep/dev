# 03 - Frontend Blueprint

The frontend is a React 19 and Vite 8 application written in JavaScript JSX first. It must be beginner-readable, reusable, and DRY.

Before implementing frontend screens, the AI must also read:

- `docs/14-frontend-appearance-and-ux.md`
- `docs/22-design-system-and-theme-tokens.md`
- `docs/16-customization-and-configuration.md`
- `docs/25-existing-app-lessons-r1-to-r7.md`
- `docs/27-visual-analytics-and-reporting.md` for charts, visual reports, or analytics pages
- `docs/28-frontend-stack-optimization-and-customer-experience.md` for frontend library, routing, table, accessibility, telemetry, and customer-experience decisions

## 1. Frontend Rules

- Pages should compose screens.
- Pages should not contain API URLs.
- Pages should not contain repeated table, modal, filter, print, or money formatting logic.
- Pages must follow the appearance, density, theme, accessibility, and design-token rules in the frontend appearance docs.
- API calls go through services.
- Server data goes through React Query hooks.
- Shared UI goes in `components`.
- Shared business logic goes in hooks and utils.
- Icons go through `AppIcon.jsx`.
- Animations go through shared Motion wrappers.
- Charts go through shared chart components and must use backend report totals.
- Routes go through React Router and central route constants.
- Accessible behavior should use Radix UI Primitives through project wrappers.
- Complex tables use TanStack Table.
- Large visible lists use TanStack Virtual.
- Frontend date formatting and report date helpers use date-fns.

## 2. Existing App Lessons To Preserve

These lessons come from the existing Al-Ghani ERP frontend and must shape R1 through R7 implementation.

R1 rules:

- Build workflow screens first. Do not replace Sale, Purchase, Returns, JV, Stock, Reports, or Settings with decorative dashboard-only screens.
- Keep daily screens dense, readable, and fast for repeated shop use.
- Product and party pickers must be keyboard-friendly and show useful context.
- Every posting or destructive action needs a confirmation dialog.
- Long forms should support draft recovery where practical.
- Every table screen needs loading, empty, error, permission, and no-overflow states.
- Reports need a catalog, filters, summaries, table view, print, PDF export, CSV or Excel export, and permission behavior.

R2 to R7 rules:

- R2 adds theme, density, saved report filters, table preferences, print customization, and module toggles.
- R3 adds license and plan-limit messaging without blocking data export.
- R4 adds approval queues, attachment views, barcode label UI, and enterprise permission states.
- R5 adds visible long-running job status for exports, imports, backups, and restore checks.
- R6 adds platform and plugin pages using the same UI primitives.
- R7 adds clear company, branch, warehouse, currency, and tax-region context selectors.

## 3. App Entry Plan

`main.jsx`

- Mounts React.
- Imports global CSS.
- Wraps app in React Query provider.
- Wraps app in router provider.
- Loads toast/notification provider if used.

`App.jsx`

- Defines main route tree.
- Applies `AuthGuard` for protected routes.
- Uses `AppShell` for authenticated screens.
- Uses role/permission guards for restricted sections.

## 4. Shared UI Components

| Component | Purpose |
| --- | --- |
| `Button` | Standard button with variants, loading state, icon support |
| `Input` | Text input with label, error, helper text |
| `Select` | Reusable select input |
| `Modal` | Dialog shell using shared Motion wrapper |
| `DataTable` | Standard table with loading, empty, pagination, action column |
| `FilterBar` | Reusable search, date range, status, and module filters |
| `Badge` | Small status labels |
| `StatusBadge` | Invoice, stock, and workflow statuses |
| `Tabs` | Settings, accounts, worker khata sections |
| `Tooltip` | Hover descriptions for icons |
| `Spinner` | Loading indicator |
| `Alert` | Error, warning, info messages |
| `EmptyState` | No data display |
| `ErrorState` | API or permission error display |
| `ConfirmDialog` | Delete, cancel, post, and destructive confirmations |
| `Pagination` | Shared pagination controls |
| `AppIcon` | Central Lucide icon wrapper |
| `RadixDialog` | Project wrapper around Radix dialog behavior |
| `RadixSelect` | Project wrapper around Radix select behavior |
| `VirtualTable` | Large-list table wrapper using TanStack Virtual where needed |
| `ColumnVisibilityMenu` | User-controlled column visibility |
| `ChartCard` | Standard chart container with title, filters, state, and export behavior |
| `KpiStatCard` | Number card for report and dashboard summaries |
| `TrendLineChart` | Time-based sales, purchase, cash, and stock trends |
| `ComparisonBarChart` | Customer, supplier, product, and category comparisons |
| `AgingBucketChart` | Receivable and payable aging buckets |

## 5. Shared Form Components

| Component | Purpose |
| --- | --- |
| `SearchPartyInput` | Search customers, suppliers, and partners |
| `SearchProductInput` | Search active products and show stock context |
| `DatePicker` | Standard date input |
| `MoneyInput` | Rupee input that converts to paisas before API submission |
| `TaxFields` | Tax percent, tax amount, and taxable toggle |
| `SeasonToggle` | Rabi, Kharif, None |
| `UnitCartonSelector` | Lets the operator enter cartons, loose units, or base units while backend stores base-unit quantities |
| `BillBookField` | Optional manual bill-book reference field that stays separate from generated invoice numbers |
| `LastPriceHint` | Shows the last allowed party/product price suggestion without making it the source of truth |
| `BatchExpiryHint` | Shows available batches, expiry, and low-stock context from backend lookup data |

## 6. State Management

Use React Query for:

- Lists
- Details
- Reports
- Dashboard data
- Lookups
- Mutations

Use React Router for:

- Public auth routes
- Protected app routes
- Restricted permission routes
- Lazy-loaded heavy modules
- Route-level error screens

Use Zustand for:

- Auth user and token metadata
- App settings needed across pages
- Notification preferences
- Temporary UI state only when shared across distant components

Do not put API list data in Zustand.

Use customer/user preferences for:

- Theme and density
- Sidebar mode
- Dashboard widgets
- Report filters
- Table columns, widths, order, and page size

## 7. Service Pattern

Each service file:

- Imports the shared Axios instance.
- Uses endpoint constants from `apiEndpoints.js`.
- Exposes readable methods.
- Does not know about UI state.

Example methods for `saleInvoiceService.js`:

- `getSaleInvoices(params)`
- `getSaleInvoice(id)`
- `createSaleInvoice(payload)`
- `updateSaleInvoice(id, payload)`
- `postSaleInvoice(id)`
- `cancelSaleInvoice(id, payload)`
- `printSaleInvoice(id)`
- `generateWhatsAppMessage(id)`
- `lookupSaleProduct(params)`

Example methods for `purchaseEntryService.js`:

- `lookupPurchaseProduct(params)`
- `warnMissingSupplierReference(payload)`

Example methods for `paymentService.js`:

- `createPayment(payload)`
- `postPayment(id)`
- `cancelPayment(id, payload)`
- `updatePaymentAllocations(id, payload)`

## 8. Hook Pattern

Each module hook:

- Calls service methods.
- Owns React Query keys.
- Exposes loading, error, data, and mutation helpers.
- Keeps page components simple.

Example responsibilities for `useSaleInvoice.js`:

- Load invoice list.
- Load one invoice.
- Create draft.
- Update draft.
- Post invoice.
- Cancel invoice.
- Refresh related queries.

## 9. Page State Requirements

Every page must define:

- Loading state
- Empty state
- Error state
- Permission denied state where relevant
- Success feedback after create/update/post/cancel/delete
- Confirmation for destructive or irreversible actions
- Print/export state where relevant

## 10. Page Groups

| Page group | Pages | Shared pieces |
| --- | --- | --- |
| Auth | Login, forgot password | auth form layout, validation |
| Dashboard | KPI dashboard | KPI card, chart, alerts, recent bills |
| Sales invoices | list, form | invoice header, product table, footer, product browser, payment modal |
| Purchase entry | list, form | purchase header, purchase line table |
| Returns | sales return, purchase return | return line tables, original bill lookup |
| Customers | list, form, ledger | party table, party ledger table |
| Suppliers | list, form, ledger | party table, party ledger table |
| Worker khata | daily, monthly | worker tabs, attendance table, payment modal |
| Partners | list, form, ledger | partner table and ledger |
| Stock | products, batches, alerts, adjustments | product table, batch table, adjustment table |
| Accounts | GL, trial balance, P&L, balance sheet, cash flow | account filters and report tables |
| Reports | report hub and report views | report catalog, shared filters, summaries, tables, print/export, job status |
| Visual analytics | report visual aids | KPI cards, chart grid, drilldown drawer, insight list, chart export helpers |
| Settings | users, roles, company, fiscal year, tax, modules | settings tabs and admin forms |

## 11. Route Plan Summary

Protected app routes:

```text
/dashboard
/sales-invoices
/sales-invoices/new
/sales-invoices/:id/edit
/purchase-entry
/purchase-entry/new
/purchase-entry/:id/edit
/sales-returns
/sales-returns/new
/purchase-returns
/purchase-returns/new
/customers
/customers/new
/customers/:id/edit
/customers/:id/ledger
/suppliers
/suppliers/new
/suppliers/:id/edit
/suppliers/:id/ledger
/party-ledger
/worker-khata
/partners
/partners/new
/partners/:id/edit
/partners/:id/ledger
/products
/products/new
/products/:id/edit
/batches
/stock-alerts
/stock-adjustments
/stock-adjustments/new
/accounts
/accounts/general-ledger
/accounts/trial-balance
/accounts/profit-loss
/accounts/balance-sheet
/accounts/cash-flow
/payments
/payments/new
/reports
/reports/analytics
/settings
```

Public routes:

```text
/login
/forgot-password
```

## 12. Forms and Validation

All major forms use:

- React Hook Form
- Zod schema
- Shared field components
- Server validation error mapping

Form submit flow:

```text
User submits -> Zod validates -> service mutation -> API validates -> success/error feedback
```

## 13. Printing and Export

Print files:

- `PrintWrapper.jsx`
- `InvoicePrintLayout.jsx`
- `ReportPrintLayout.jsx`
- `print.css`

Export utilities:

- `exportPdf.js`
- `exportExcel.js`

Rules:

- Reports and invoices must look readable in print.
- Export filters must match visible filters.
- Large exports should call backend jobs when needed.
- Export buttons must show working, success, failure, and permission states.
- Report print layouts must use backend totals and not frontend recalculations.
- Customer-facing print, PDF, export, and WhatsApp templates must never show profit, cost, margin, or internal-only fields.

## 13A. ERP Entry Screen Requirements

Sales invoice and purchase entry screens must preserve the fast shop workflow from the source recaps while staying in the current React architecture.

Sales invoice screen:

- Cash/Credit mode toggle.
- Optional Bill Book number.
- Party code/name search with unique Tab autofill and picker fallback.
- Product code/name search with unique Tab autofill and product browser fallback.
- Product lookup context: stock, batch, expiry, default sale price, last party price, and pack/carton settings.
- Unit/carton selector per line.
- Sticky totals footer with previous balance, current bill, paid today, and remaining balance where relevant.
- Post confirmation, print A4, print A5, generate WhatsApp message, and close actions after posting.

Purchase entry screen:

- Supplier search with code/name/mobile support.
- Supplier invoice number and optional short reference.
- Product lookup with batch, expiry, carton/unit, expected sale price, MRP/FRP, commission, and price-change warning.
- Optional vehicle and driver fields.
- Partial shipment fields hidden unless the module is enabled.
- Sticky summary footer and post warning when required supplier reference data is missing.

Payment screens:

- Party search, amount, date, payment method, direction, optional notes, and optional allocation table.
- Allocation rows show target document, open amount, allocated amount, and remaining amount.
- Overpayment is shown as party credit, not hidden.

## 14. Visual Analytics

Read `docs/27-visual-analytics-and-reporting.md` before implementing charts.

Rules:

- Use Recharts for normal dashboard and report charts.
- Reserve Apache ECharts for later advanced BI pages.
- Use Motion only for the page, card, modal, or drawer shell; do not animate serious financial values.
- Every chart has loading, empty, error, no-data, and permission-denied states.
- Every chart uses the same filters as the matching report table.
- Every chart can link back to a detailed report table or drilldown.
- Backend totals and chart aggregations are authoritative.
- Print and PDF exports include filters, generated timestamp, and backend totals.

## 15. Beginner Readability Rules

- Use clear prop names.
- Keep components small.
- Use module hooks to hide API details.
- Use shared UI instead of rebuilding controls.
- Keep route names and service method names aligned.
- Keep files focused on one idea.

## 16. Frontend Testing

Use focused tests for:

- Login form validation.
- Page guards.
- Data table empty/loading/error states.
- Invoice line calculations.
- Money input conversion.
- Role-based sidebar visibility.
- Report filter behavior.
- Chart loading, empty, error, no-data, permission, drilldown, and export behavior.
- Critical form submission flows.
- Theme and density behavior.
- Keyboard navigation for invoice entry.
- Accessibility checks for labels, focus, contrast, and error messages.

Testing tools:

- Vitest for unit and component tests.
- React Testing Library for user-facing behavior.
- MSW for API mocking without changing app services.
- Playwright for browser workflow tests.
- axe-core for automated accessibility checks.

## 17. Production Frontend Hardening

The frontend must remain usable when data is slow, a request fails, a staff member lacks permission, or a browser is refreshed in the middle of work.

Required rules:

- Add route-level error boundaries and friendly fallback screens.
- Use one shared API error mapper so validation errors, permission errors, not-found errors, conflict errors, and server errors look consistent.
- Never store passwords, tokens, full invoices, ledgers, exports, or private notes in local storage.
- Use secure cookie-based auth behavior when the backend stack supports it.
- Use React Query retry rules carefully: retry safe reads, do not blindly retry money-changing mutations.
- Disable submit buttons while a mutation is running and protect against double submits.
- Show unsaved-change warnings on long forms such as invoices, purchases, settings, and report builders.
- Preserve filters, search, pagination, and table density where it improves daily staff workflow.
- Use virtualized tables only for large datasets and keep normal tables simpler where data is small.
- Keep Motion animations short, optional, and respectful of reduced-motion settings.
- Every page must have loading, empty, error, success, permission-denied, and offline/slow-network behavior where relevant.
- Frontend logs and telemetry must not include sensitive business data.
- Performance budgets must be checked before release: initial load, route transition time, table interaction, report filter response, and chart rendering.
- Handler-facing updates must explain visible UI changes in non-technical language.
