# 02 - Backend Blueprint

The backend is a Laravel 13 REST API. It owns validation, permissions, workflows, accounting safety, stock safety, audit logs, queues, and report data.

## 1. Backend Rules

- Controllers are thin.
- Services contain business workflow logic.
- Repositories contain reusable query logic.
- Form Requests contain validation.
- Resources control API output.
- Policies enforce security.
- Jobs handle slow work.
- Transactions protect stock, ledgers, payments, and audit logs.
- Money is stored as integer paisas.

## 2. Existing App Lessons To Preserve

These lessons come from the existing Al-Ghani ERP backend and must shape R1 through R7 implementation.

R1 rules:

- Services own business workflows. Controllers must not calculate money, stock, ledger, report totals, backup behavior, or posting side effects.
- Every posting workflow runs inside a database transaction.
- Stock deduction, stock restoration, FIFO, batch balances, negative-stock checks, stock alerts, and reconciliation go through one stock service boundary.
- Document numbers come from a locked sequence service.
- Reports are a first-class backend module. Backend owns filters, totals, opening balances, closing balances, export rows, and print data.
- Backups, restore proof, health checks, readiness reports, and audit logs are backend product features.
- Destructive actions require explicit confirmation and audit logs.

R2 to R7 rules:

- R2 adds settings-driven customization, saved reports, custom fields, print templates, and module toggles.
- R3 adds optional license and plan enforcement through middleware or policies, not scattered conditionals.
- R4 adds approval workflow interception before service `post` methods create stock or ledger side effects.
- R5 adds restore verification, evidence logs, incident-ready health checks, and report export history.
- R6 adds public API, webhooks, report builder datasets, and plugin-safe service boundaries.
- R7 adds company, branch, warehouse, currency, and tax-region context enforced server-side.

## 3. Shared Backend Foundation

Create these shared files early:

| File group | Purpose |
| --- | --- |
| `app/Support/ApiResponse.php` | Standard success and error envelopes |
| `app/Support/Money.php` | Paisa/rupee conversion helpers |
| `app/Support/DateRange.php` | Shared date range parsing |
| `app/Support/ReportFilters.php` | Shared report filter parsing |
| `app/Support/ReadinessCheck.php` | Shared local and production readiness checks |
| `app/Exceptions/*` | Business exceptions such as insufficient stock |
| `app/Enums/*` | Stable values for statuses, roles, seasons, movement types |
| `config/erp.php` | ERP defaults, feature toggles, fiscal behavior |

## 4. Controller Pattern

Every controller method follows this pattern:

```text
1. Authorize the action.
2. Read validated data from a Form Request.
3. Call one Service method.
4. Return one Resource or Collection.
5. Do not calculate business rules in the controller.
```

Example responsibility split:

| Layer | Does |
| --- | --- |
| Controller | Receives request and returns response |
| Request | Validates input |
| Policy | Allows or blocks action |
| Service | Executes workflow |
| Repository | Fetches data with filters |
| Resource | Shapes output |

## 5. Module File Plan

| Module | Controller | Service | Main requests | Resources | Policy | Tests |
| --- | --- | --- | --- | --- | --- | --- |
| Auth | `AuthController` | `AuthService` | `LoginRequest` | `UserResource` | none for login | Login/logout/current user |
| Dashboard | `DashboardController` | dashboard methods in `ReportService`, `AnalyticsQueryService` | filter request if needed | dashboard resources or arrays | `ReportPolicy` | KPI and chart loading |
| Sales invoices | `SaleInvoiceController` | `SaleInvoiceService` | store, update, post, cancel | invoice and line resources | `SaleInvoicePolicy` | create, update, post, cancel, print |
| Purchase entry | `PurchaseEntryController` | `PurchaseEntryService` | store, update, post, cancel | purchase resources | `PurchaseEntryPolicy` | stock increase and ledger posting |
| Sales returns | `SalesReturnController` | `SalesReturnService` | store return | return resources | sales policy or own policy | restock and ledger reversal |
| Purchase returns | `PurchaseReturnController` | `PurchaseReturnService` | store return | return resources | purchase policy or own policy | stock decrease and payable changes |
| Customers | `CustomerController` | party/customer service methods | store, update | customer resources | `CustomerPolicy` | CRUD and ledger |
| Suppliers | `SupplierController` | party/supplier service methods | store, update | supplier resources | `SupplierPolicy` | CRUD and ledger |
| Party ledger | `PartyLedgerController` | `PartyLedgerService` | ledger filter request | ledger resources | `ReportPolicy` | debit/credit range |
| Workers | `WorkerController` | `WorkerKhataService` | worker, attendance, salary requests | worker resources | `WorkerPolicy` | attendance and salary |
| Partners | `PartnerController` | partner service methods | store, update | partner resources | partner policy | CRUD and ledger |
| Products | `ProductController` | product service methods | store, update | product resources | `ProductPolicy` | CRUD and lookup |
| Batches | `BatchController` | `StockLedgerService` | filter request | batch resources | `ProductPolicy` | batch balance |
| Stock alerts | `StockAlertController` | `StockAlertService` | threshold update | alert resources | `ProductPolicy` | threshold detection |
| Stock adjustments | `StockAdjustmentController` | `StockLedgerService` | store adjustment | adjustment resources | `StockAdjustmentPolicy` | adjustment stock movement |
| Accounts | account controllers | `JournalService`, `ReportService` | report filters | journal/account resources | `ReportPolicy` | balanced ledgers |
| Reports | report controllers | report services | report filters, export request, visual request | report and chart resources | `ReportPolicy` | filters, totals, export, print, visuals |
| Payments | `PaymentController` | `PaymentService` | store, post, cancel, allocate | payment and allocation resources | `PaymentPolicy` | receipt/payment posting, allocation, overpayment |
| WhatsApp messages | `WhatsAppMessageController` | `WhatsAppMessageService` | generate message request | message log resource | invoice/report policies | template generation and no business mutation |
| Lookups | `LookupController`, focused lookup controllers where needed | `ProductLookupService`, `PartyLookupService`, `LookupSettingService` | lookup filter requests | lookup resources | module policies | unique match, ambiguous match, permission filtering |
| Users/settings | `UserController`, `SettingController` | settings/user service methods | user/settings requests | user/settings resources | `UserPolicy` | admin-only workflows |

## 6. Service Responsibilities

`AuthService`

- Validate login credentials.
- Create and revoke Sanctum tokens.
- Return current user with roles and permissions.

`SaleInvoiceService`

- Create draft invoices.
- Update draft invoices.
- Handle cash sale, credit sale, selected-party cash sale, optional Bill Book number, and split-payment metadata according to settings.
- Convert carton/unit entry into base-unit quantities and snapshot `units_per_carton` on each line.
- Request product lookup data for stock, batch, expiry, default sale price, and last party price suggestions.
- Validate stock before posting.
- Post invoice inside a transaction.
- Deduct stock through `StockLedgerService`.
- Post journal entries through `JournalService`.
- Save per-line costing/profit snapshots for protected internal reports only.
- Write audit logs.
- Cancel posted invoices only through a reversal workflow.

`PurchaseEntryService`

- Create and update purchase drafts.
- Post purchases.
- Capture supplier invoice number, short reference, supplier batch number, expiry, cartons/units, expected sale price, commission, MRP/FRP, and delivery details where provided.
- Warn when configured supplier invoice reference fields are missing before posting.
- Convert carton/unit entry into base-unit quantities and snapshot `units_per_carton`.
- Copy supplier batch and expiry data onto created product batches.
- Support partial shipment metadata when the future purchase-order flow is enabled.
- Increase stock and create batches.
- Post payable/cash journal entries.
- Write audit logs.

`SalesReturnService`

- Validate original invoice reference where used.
- Restock returned items.
- Reverse revenue/receivable effects.
- Write audit logs.

`PurchaseReturnService`

- Validate returned quantities.
- Reduce stock.
- Reverse payable or cash effects.
- Write audit logs.

`StockLedgerService`

- Create stock movements for sale, purchase, return, and adjustment.
- Calculate available stock.
- Calculate batch balances.
- Block negative stock unless a future setting explicitly allows it.
- Trigger stock alert checks.

`JournalService`

- Create balanced journal entries.
- Enforce debit total equals credit total.
- Provide account balance calculations.
- Support reversal entries.

`PartyLedgerService`

- Build customer, supplier, partner, and combined ledgers.
- Return opening balance, movement rows, and closing balance.
- Treat parties as role-capable accounts, so a party can be customer, supplier, partner, or more than one role.
- Use ledger balances and roles instead of hardcoded account-type labels for receivable/payable reports.

`PaymentService`

- Record customer receipts, supplier payments, partner payments, and worker-related payments where routed through accounting.
- Post cash/bank/accounting effects inside a transaction.
- Apply optional allocations to invoices or purchase entries.
- Keep unallocated overpayment visible on the party ledger.
- Validate supplier tax deduction amount, reason, and configured account before posting.
- Cancel posted payments only through reversal or a clearly audited correction workflow.

`ProductLookupService`

- Search by product code, name, alias, category, supplier/company, and active status.
- Return current stock, available batches, expiry hints, default sale price, last party price, pack/carton settings, and permission-safe cost data.
- Support unique-match autofill for keyboard workflows and clear ambiguous-match results for picker modals.

`WhatsAppMessageService`

- Generate message text from approved templates and posted source records.
- Store `whatsapp_message_logs` snapshots with actor, target party, source record, and generated text.
- Never mutate invoices, payments, stock, ledgers, or posting state.
- Block profit, cost, margin, and internal-only fields from all message placeholders.

`WorkerKhataService`

- Manage workers.
- Record attendance.
- Record daily wages and monthly salary payments.
- Produce worker reports.

`ReportService`

- Produce sales, purchase, stock, party, worker, account, dashboard, and export data.
- Use shared filters.
- Keep expensive reports queue-friendly.
- Delegate report families to focused services when queries become large: sales, purchase, stock, financial, party, and worker reports.
- Return backend-owned totals and opening/closing balances.
- Never rely on frontend recalculation for financial truth.

`ReportVisualizationService` and `AnalyticsQueryService`

- Produce KPI cards, chart series, aging buckets, trend lines, and drilldown context.
- Reuse report filters and permissions.
- Return chart-ready data without moving business calculations to the frontend.
- Keep financial chart totals consistent with report table totals.
- Cache or queue expensive visual analytics when datasets become large.

`ReportExportService`

- Produce CSV, Excel, and PDF output from the same filters as visible reports.
- Escape CSV formula-injection values.
- Use queued jobs for large exports.
- Store export status and failure messages where background exports are used.

`BackupService`, `RestoreService`, and `ReadinessReportService`

- Create backups.
- Verify backup destinations.
- Restore only after explicit confirmation.
- Verify restored data through row counts or checksums where practical.
- Produce readable health and readiness output for setup, startup, and deployment checks.

`AuditLogService`

- Write structured audit records for important actions.
- Include actor, action, module, record, old values, new values, IP, and user agent when available.

## 7. Repository Plan

Use repositories only when query logic is shared or complex. Avoid creating empty repositories that add no value.

| Repository | Main queries |
| --- | --- |
| `SaleInvoiceRepository` | list filters, search, status, party, date, fiscal year |
| `PurchaseEntryRepository` | list filters, supplier, date, status |
| `ProductRepository` | product lookup, low stock, active products |
| `PartyRepository` | party lookup across customer/supplier/partner |
| `StockMovementRepository` | stock cards, batch balances, movement history |
| `JournalEntryRepository` | ledger, trial balance, account balances |
| `ReportRepository` | only if report queries become large and shared |

## 8. Request Validation Plan

Every write endpoint gets a Form Request.

Common validation rules:

- IDs must exist in the correct table.
- Money input must be converted to integer paisas before persistence.
- Quantities must be positive.
- Posted records cannot be edited using update endpoints.
- Return quantity cannot exceed sold or purchased quantity.
- Adjustment reason is required.
- Payment allocation cannot exceed payment amount.
- Supplier tax deduction requires amount, reason, and configured account.
- Manual batch override requires permission.
- Carton/unit entry must convert to a positive base-unit quantity.
- Supplier invoice short reference can warn or block according to settings.
- Tax is optional when tax module is disabled and validated when enabled.
- Report filters validate date ranges, report ids, export formats, and permission-sensitive filters.
- Restore, import, reconciliation, and destructive maintenance requests require explicit confirmation fields.

## 9. Policy Plan

Policy names:

- `SaleInvoicePolicy`
- `PurchaseEntryPolicy`
- `CustomerPolicy`
- `SupplierPolicy`
- `WorkerPolicy`
- `PartnerPolicy`
- `ProductPolicy`
- `StockAdjustmentPolicy`
- `PaymentPolicy`
- `WhatsAppMessagePolicy` where message generation has separate controls
- `ReportPolicy`
- `UserPolicy`
- `SettingPolicy`
- `BackupPolicy`
- `RestorePolicy`

Common policy actions:

- `viewAny`
- `view`
- `create`
- `update`
- `delete`
- `post`
- `cancel`
- `export`
- `restore`
- `approve`

## 10. Resource Plan

Resources should:

- Return stable keys.
- Avoid leaking internal columns.
- Include display-ready money fields only when useful.
- Keep raw paisa fields where frontend calculations need exact values.
- Include relationships only when requested or needed.

Collection resources should include pagination metadata in `meta`.

## 11. Events, Observers, and Jobs

Events:

- `InvoicePosted`
- `PurchasePosted`
- `StockLevelChanged`
- `WorkerPaymentRecorded`
- `ReportExportRequested`
- `BackupCreated`
- `RestoreVerified`

Listeners:

- `CheckStockAlertThreshold`
- `LogAuditTrail`
- `QueueReportExport`
- `UpdateReadinessStatus`

Jobs:

- `ExportReportJob`
- `ImportProductsJob`
- `ImportPartiesJob`
- `RunDatabaseBackupJob`
- `VerifyBackupJob`
- `RunReadinessCheckJob`

Observers:

- Use observers for audit-friendly lifecycle hooks.
- Do not hide important business workflows inside observers if it makes the flow hard for beginners.

## 12. Seeders

Required seeders:

- `RoleSeeder`
- `PermissionSeeder`
- `AdminUserSeeder`
- `ChartOfAccountSeeder`
- `FiscalYearSeeder`
- `SettingSeeder`
- `TaxRateSeeder`
- Optional demo data seeders for local development only

## 13. Backend Tests

Feature tests:

- Login works and invalid login fails.
- Admin can manage users/settings.
- Salesman can create sales invoice but cannot view financial reports.
- Accountant can view ledgers but cannot edit system settings.
- Sale posting deducts stock and creates balanced journals.
- Purchase posting increases stock and creates balanced journals.
- Returns update stock and ledgers.
- Stock adjustment requires reason and writes audit log.
- Report filters return expected ranges.
- Report exports use the same filters as visible report data.
- CSV export escapes formula-like values.
- Backup can be created and restore verification can read expected counts.
- Readiness checks report database, migrations, storage, backup folder, queue, scheduler, and app URL status.
- Duplicate posting requests do not create duplicate posted documents.
- Queue job retry does not duplicate import/export/backup side effects.

Unit tests:

- Money conversion.
- Journal balancing.
- Stock availability.
- Party ledger opening/closing balance.
- Report filter parsing.
- Document sequence locking.
- Readiness check result formatting.
- Idempotency key behavior for risky actions.

## 14. Production Backend Hardening

Every backend module must be safe under real staff usage, repeated clicks, slow networks, and failed jobs.

Required rules:

- Use database transactions for posting sales, purchases, returns, stock adjustments, payments, fiscal-year closing, imports, and restore operations.
- Use row locks or sequence locks when creating invoice numbers, purchase numbers, journal numbers, and other business document numbers.
- Write mutations so duplicate browser submissions do not create duplicate posted records.
- Accept idempotency keys for dangerous or expensive actions such as posting, cancelling, importing, exporting, and backup requests.
- Map business conflicts to clear API errors, for example `409 Conflict` for duplicate posting and `422 Unprocessable Entity` for validation/business rule failures.
- Add request IDs or correlation IDs to logs, audit records, queued jobs, and error reports.
- Queue jobs must be retry-safe. A retried export, import, backup, notification, or report job must not create duplicate business side effects.
- Queue jobs must record status as pending, running, succeeded, failed, or cancelled where the frontend needs progress.
- Observers may add audit-friendly lifecycle records, but core business decisions must remain visible in services.
- Production must use Laravel config cache, route cache, and optimized autoload where safe.
- Health and readiness endpoints must confirm service status without exposing secrets, stack traces, database passwords, paths, or private customer data.
- Backend logs must not contain passwords, tokens, full invoice payloads, ledger exports, backup contents, or private notes.
- Long-running import/export/backup actions must return a job id and let the frontend poll status.
- Risky backend tasks must include a simple Handler explanation before start and after completion.
