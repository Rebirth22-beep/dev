# 06 - Page and Route Plan

This document maps every planned frontend page to its route, service, hook, permissions, states, and test scenario.

## 1. Route Rules

- Public routes are only for unauthenticated screens.
- Protected routes require `AuthGuard`.
- Restricted routes also require role or permission checks.
- Each route maps to one page file.
- Page files should stay small by using shared components and module hooks.

## 2. Public Routes

| Route | Page | Purpose | Test |
| --- | --- | --- | --- |
| `/login` | `LoginPage.jsx` | User login | Valid login, invalid login, validation messages |
| `/forgot-password` | `ForgotPasswordPage.jsx` | Password reset request placeholder or future flow | Form validation and success state |

## 3. Dashboard

| Route | Page | Service | Hook | Permissions |
| --- | --- | --- | --- | --- |
| `/dashboard` | `DashboardPage.jsx` | `dashboardService` | `useDashboardData` | authenticated user |

Required states:

- Loading KPI cards
- Empty dashboard data
- API error
- Stock alert widget state
- Recent bills state

Test scenario:

- Dashboard renders KPIs and handles loading/error.

## 4. Sales Invoices

| Route | Page | Purpose |
| --- | --- | --- |
| `/sales-invoices` | `SalesInvoicePage.jsx` | List, search, filter, print, view actions |
| `/sales-invoices/new` | `SalesInvoiceFormPage.jsx` | Create draft sale invoice |
| `/sales-invoices/:id/edit` | `SalesInvoiceFormPage.jsx` | Edit draft sale invoice |

Shared components:

- `InvoiceHeader`
- `ProductLineTable`
- `ProductBrowserModal`
- `PartyWiseBillsModal`
- `RecentBillsDrawer`
- `InvoiceFooter`
- `SplitPaymentModal`
- `UnitCartonSelector`
- `BillBookField`
- `LastPriceHint`
- `BatchExpiryHint`

Service:

- `saleInvoiceService`

Hook:

- `useSaleInvoice`
- `useDraftRestore`

Permissions:

- Admin: full
- Salesman: create, edit draft, post if allowed, print
- Accountant: view and report access where configured

Required states:

- Product lookup loading
- Party lookup loading
- Draft restored
- Last party price unavailable
- Ambiguous product or party match
- Insufficient stock error
- Post confirmation
- Cancel confirmation
- Print view
- WhatsApp message generated
- WhatsApp message blocked because template contains internal-only fields

Test scenarios:

- Add invoice line and calculate totals.
- Save draft.
- Post invoice.
- Block editing posted invoice.
- Show stock error.
- Generate WhatsApp text after posting without changing invoice data.
- Convert carton/unit entry to backend base quantity.

## 5. Purchase Entry

Routes:

- `/purchase-entry`
- `/purchase-entry/new`
- `/purchase-entry/:id/edit`

Page files:

- `PurchaseEntryPage.jsx`
- `PurchaseEntryFormPage.jsx`

Shared components:

- `PurchaseHeader`
- `PurchaseLineTable`
- `SupplierInvoiceReferenceField`
- `PurchaseDeliveryFields`
- `ExpectedSaleRateField`

Service:

- `purchaseEntryService`

Hook:

- `usePurchaseEntry`

Test scenarios:

- Create draft purchase.
- Add product batch.
- Capture supplier invoice reference, supplier batch, expiry, carton/unit quantity, expected sale rate, MRP/FRP, and commission.
- Show post warning when required supplier invoice reference is missing.
- Post purchase and increase stock.
- Block editing posted purchase.

## 6. Returns

Sales returns:

- `/sales-returns`
- `/sales-returns/new`

Purchase returns:

- `/purchase-returns`
- `/purchase-returns/new`

Required behavior:

- Search original invoice or purchase where applicable.
- Add return lines.
- Validate return quantities.
- Post return.
- Update stock and ledger through backend services.

Test scenarios:

- Return quantity cannot exceed original quantity.
- Sales return restocks product.
- Purchase return reduces stock.

## 7. Customer Pages

Routes:

- `/customers`
- `/customers/new`
- `/customers/:id/edit`
- `/customers/:id/ledger`

Page files:

- `CustomerListPage.jsx`
- `CustomerFormPage.jsx`
- `CustomerLedgerPage.jsx`

Shared components:

- `CustomerTable`
- `CustomerLedgerTable`

Service:

- `customerService`

Hook:

- `useCustomer`

Required states:

- Empty customer list
- Duplicate phone/email validation
- Ledger loading
- Ledger export/print

## 8. Supplier Pages

Routes:

- `/suppliers`
- `/suppliers/new`
- `/suppliers/:id/edit`
- `/suppliers/:id/ledger`

Page files:

- `SupplierListPage.jsx`
- `SupplierFormPage.jsx`
- `SupplierLedgerPage.jsx`

Service:

- `supplierService`

Hook:

- `useSupplier`

Required states:

- Empty supplier list
- Validation errors
- Ledger loading
- Ledger export/print

## 9. Party Ledger

Route:

- `/party-ledger`

Page:

- `PartyLedgerPage.jsx`

Purpose:

- Search by party.
- Filter by date.
- Show opening balance, debit, credit, closing balance.
- Print and export.

Service:

- `partyLedgerService`

Hook:

- `usePartyLedger`

## 10. Worker Khata

Route:

- `/worker-khata`

Page:

- `WorkerKhataPage.jsx`

Tabs:

- Daily wage
- Monthly salary

Components:

- `DailyWageTab`
- `MonthlySalaryTab`
- `WorkerAttendanceTable`
- `WorkerPaymentModal`
- `WorkerFormModal`

Required behavior:

- Create worker.
- Mark attendance.
- Record payment.
- View worker balance.
- Print worker report.

## 11. Partner Pages

Routes:

- `/partners`
- `/partners/new`
- `/partners/:id/edit`
- `/partners/:id/ledger`

Page files:

- `PartnerListPage.jsx`
- `PartnerFormPage.jsx`
- `PartnerLedgerPage.jsx`

Purpose:

- Manage partner accounts.
- View partner ledger.
- Support future profit sharing reports.

## 12. Stock Pages

Product register:

- `/products`
- `/products/new`
- `/products/:id/edit`

Batch tracking:

- `/batches`

Stock alerts:

- `/stock-alerts`

Stock adjustments:

- `/stock-adjustments`
- `/stock-adjustments/new`

Required behavior:

- Product CRUD.
- Batch visibility.
- Low stock list.
- Manual adjustment with required reason.
- Stock movement history.

Test scenarios:

- Product can be created.
- Low stock threshold appears.
- Adjustment requires reason.
- Posted adjustment changes stock.

## 13. Account Pages

Routes:

- `/accounts`
- `/accounts/general-ledger`
- `/accounts/trial-balance`
- `/accounts/profit-loss`
- `/accounts/balance-sheet`
- `/accounts/cash-flow`

Required behavior:

- Date and fiscal-year filters.
- Print/export.
- Permission checks.
- Empty state when no ledger entries exist.

Test scenarios:

- Accountant can view reports.
- Salesman cannot view financial reports.
- Trial balance totals debit and credit.

## 13A. Payments

Routes:

- `/payments`
- `/payments/new`
- `/payments/:id`

Page files:

- `PaymentListPage.jsx`
- `PaymentFormPage.jsx`
- `PaymentDetailPage.jsx`

Shared components:

- `PaymentHeader`
- `PaymentAllocationTable`
- `PartyBalancePreview`
- `PaymentMethodSelect`

Service:

- `paymentService`

Hook:

- `usePayment`

Required behavior:

- Record customer receipts and supplier payments.
- Allocate a payment to one or more invoices or purchase entries.
- Show overpayment as party credit.
- Support supplier tax deduction only when configured and with a required reason.
- Post and cancel through backend services only.

Required states:

- Party lookup loading.
- Open document loading.
- Allocation validation error.
- Overpayment preview.
- Permission denied.
- Post confirmation.

Test scenarios:

- Payment posts to ledger.
- Allocation cannot exceed payment amount.
- Supplier tax deduction requires reason.
- Posted payment cannot be silently edited.

## 14. Reports

Route:

- `/reports`
- `/reports/analytics`

Page:

- `ReportsPage.jsx`

Frontend files:

- `reportCatalog.js`
- `VisualAnalyticsPage.jsx`
- `ReportPicker.jsx`
- `ReportFilterBar.jsx`
- `ReportSummaryCards.jsx`
- `ReportTable.jsx`
- `ReportExportButtons.jsx`
- `ReportVisualSection.jsx`
- `ReportChartGrid.jsx`
- `ReportDrilldownDrawer.jsx`
- `ReportInsightList.jsx`

Report views:

- `SalesReportView`
- `PurchaseReportView`
- `StockReportView`
- `PartyReportView`
- `WorkerReportView`
- `FinancialReportView`

Hooks and helpers:

- `useReports.js`
- `useReportExport.js`
- `useReportVisuals.js`
- `useAnalyticsDrilldown.js`
- `reportColumns.js`
- `reportFormatters.js`
- `chartFormatters.js`
- `chartExportHelpers.js`

Required behavior:

- Report selector hub.
- Shared filters.
- Saved filters in R2.
- Permission-aware report list.
- Backend-owned totals and summaries.
- Table view with no-data state.
- Visual analytics with KPI cards, trend charts, comparison charts, aging charts, and drilldown links.
- Print.
- Excel export.
- PDF export.
- Background export state for large reports.
- Export failure state.
- Export history in R5 and later.

R1 reports:

- Sales register
- Purchase register
- Stock report
- Party balance
- Worker report
- Trial balance
- Profit and loss
- Balance sheet
- Cash book
- Bank book

R1 visual aids:

- Sales trend chart.
- Purchase trend chart.
- Stock risk or low-stock chart.
- Receivable and payable aging chart.
- Worker attendance or wage trend where data exists.
- Profit and loss trend where ledger data exists.

R2 to R7 report expansion:

- R2: saved filters, custom columns, custom print headers.
- R3: plan-limited exports only if monetization is enabled.
- R4: approval, audit, branch, and warehouse filters.
- R5: export history, reproducibility, and reliability evidence.
- R6: report builder over approved datasets.
- R7: multi-company, multi-branch, multi-warehouse, multi-currency, tax-region, and consolidation reports.

Visual analytics rules:

- Charts must use the same filters as the table report.
- Charts must not replace table reports, print reports, or exports.
- Backend totals and backend aggregations are authoritative.
- Financial analytics require financial report permission.

## 15. Settings

Route:

- `/settings`

Page:

- `SettingsPage.jsx`

Tabs:

- `UserManagementTab`
- `RoleManagementTab`
- `CompanySettingsTab`
- `FiscalYearTab`
- `TaxSettingsTab`
- `ModuleSettingsTab`

Permissions:

- Admin only by default.

Required behavior:

- Manage users.
- View roles and permissions.
- Update company details.
- Manage active fiscal year.
- Enable/disable tax.
- Enable/disable planned modules where supported.

## 16. Route Acceptance Checklist

For each route:

- Page file exists.
- Route constant exists.
- Sidebar nav item exists when relevant.
- Required permission exists.
- Service method exists.
- Hook exposes data and mutations.
- Loading, empty, error, and permission states exist.
- At least one test scenario is documented or implemented.

## 17. Production Page Contract

Every production page must define the same minimum contract before implementation.

- Route path.
- Page file.
- Required role or permission.
- Backend endpoint or local-only source.
- Main reusable components.
- Service methods.
- Query and mutation hooks.
- Form schema where inputs exist.
- Loading state.
- Empty state.
- Error state.
- Permission-denied state.
- Unsaved-change behavior where forms are long or important.
- Print/export behavior where business records or reports are shown.
- Audit log trigger where the page changes important data.
- Test scenario.
- Handler explanation when the page changes an important business workflow.
