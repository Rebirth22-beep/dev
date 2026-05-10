# 07 - Module Workflows

This document defines the business workflows that must be implemented in services, not controllers or pages.

For detailed business rules, the AI must also read `docs/15-business-logic-detailed-rules.md` before implementing sales, purchase, stock, ledger, tax, return, worker, or fiscal-year behavior.

## 1. Universal Workflow Rules

- Validate first.
- Authorize before changing data.
- Use database transactions for business writes.
- Write audit logs for important actions.
- Keep money in paisas.
- Use clear status changes.
- Never silently skip stock or ledger updates.
- If a business rule affects money, stock, tax, fiscal year, permissions, or audit logs, document and test it before implementation is accepted.

## 2. Sales Invoice Workflow

Draft creation:

```text
User selects customer -> adds products -> enters payment/tax/season -> saves draft
```

Posting:

```text
Validate draft -> check fiscal year -> check stock -> calculate totals -> deduct stock -> create journal entry -> mark posted -> write audit log
```

Cancellation:

```text
Validate posted invoice -> create reversal stock movements -> create reversal journal -> mark cancelled -> write audit log
```

Rules:

- Draft invoices can be edited.
- Posted invoices cannot be edited directly.
- Cancellation must keep history.
- Cash sale posts cash movement; the customer balance footer is hidden in cash mode.
- Credit sale posts receivable movement and shows previous balance, this bill, paid today, and remaining balance.
- Each line stores a `units_per_carton_snapshot` and is converted to base units before stock deduction.
- After posting, the user chooses one of four actions: Print A4, Print A5, Generate WhatsApp message, or Close. The default print size comes from settings. The WhatsApp action is generation-only and never blocks posting.

## 3. Purchase Entry Workflow

Draft creation:

```text
User selects supplier -> adds products and batch data -> enters payment/tax -> saves draft
```

Posting:

```text
Validate draft -> check fiscal year -> create/increase batches -> create stock movements -> create journal entry -> mark posted -> write audit log
```

Rules:

- Purchase posting increases stock.
- Batch number is required when batch tracking is enabled. Supplier batch number and expiry date are captured per line and copied to `product_batches`.
- Credit purchase posts payable movement.
- The supplier invoice number is captured on the header and is searchable later.
- Optional vehicle number and driver name are captured on the header when used.
- Partial shipments are supported. A second purchase entry can be linked to the same parent purchase order and posts only the additional received stock.

## 4. Sales Return Workflow

```text
Select original sale or customer -> add return lines -> validate quantities -> restock items -> reverse revenue/receivable/cash as needed -> write audit log
```

Rules:

- Returned quantity cannot exceed sold quantity.
- Returned batch should match original batch when available.
- Return should reference original invoice when possible.

## 5. Purchase Return Workflow

```text
Select original purchase or supplier -> add return lines -> validate stock availability -> reduce stock -> reverse payable/cash as needed -> write audit log
```

Rules:

- Cannot return more stock than available.
- Posted return creates stock movement and journal entry.

## 6. Stock Movement Workflow

Every stock change creates a `stock_movements` row.

Movement types:

- purchase_in
- sale_out
- sales_return_in
- purchase_return_out
- adjustment_in
- adjustment_out
- opening_balance
- future_transfer_in
- future_transfer_out

Rules:

- Stock movements are not edited after creation.
- Corrections use adjustments.
- Negative stock is blocked in R1.

## 7. Stock Adjustment Workflow

```text
Create adjustment draft -> require reason -> choose product/batch -> enter increase or decrease -> post adjustment -> create stock movement -> write audit log
```

Rules:

- Adjustment reason is required.
- Adjustment posting is permission-restricted.
- Decrease cannot make stock negative.

## 8. Journal Posting Workflow

```text
Build lines -> validate accounts -> calculate debit total -> calculate credit total -> require equality -> save journal entry and lines -> link source record
```

Rules:

- Debit total must equal credit total.
- Journal source should identify invoice, purchase, return, payment, salary, or adjustment.
- Reversals create new journal entries instead of editing old ones.

## 9. Party Ledger Workflow

Ledger calculation:

```text
Opening balance before start date -> movements in date range -> closing balance
```

Sources:

- Sales invoices
- Purchases
- Returns
- Payments
- Journal entries
- Opening balances

Rules:

- Ledger rows must be explainable to a beginner.
- Each row should show date, source, description, debit, credit, and running balance.

## 9A. Payment Workflow

Customer receipt:

```text
Select party -> enter amount/method/date -> optionally allocate to invoices -> post payment -> create journal entry -> update party ledger -> write audit log
```

Supplier payment:

```text
Select supplier -> enter amount/method/date -> optionally allocate to purchase entries -> handle tax deduction when configured -> post payment -> create journal entry -> update party ledger -> write audit log
```

Rules:

- Allocation is optional; unallocated payment applies to the party running balance.
- Allocation totals cannot exceed payment amount.
- Overpayment remains visible as party credit.
- Posted payments cannot be silently edited.
- Tax deduction requires configured tax account and a reason.

## 10. Worker Khata Workflow

Daily wage:

```text
Create worker -> mark attendance -> calculate daily wage -> record payment -> show balance
```

Monthly salary:

```text
Create worker -> set salary -> record monthly salary/payment -> show balance
```

Rules:

- Worker payments create audit logs.
- Worker reports support date/month filters.

## 11. Partner Workflow

R1:

- Create partners.
- Track partner ledger.
- Support manual journal entries.

Future:

- Profit sharing.
- Capital accounts.
- Partner withdrawals.

## 12. Reports Workflow

```text
User chooses report -> enters filters -> frontend calls API -> backend validates filters -> ReportService queries data -> resource returns rows -> frontend prints/exports
```

Visual report flow:

```text
User opens analytics -> uses same filters -> frontend calls visual API -> ReportVisualizationService returns summary cards and charts -> user drills down to source report table
```

Rules:

- Report filters must match exports.
- Large exports should use jobs.
- Reports should include totals.
- Backend owns totals, opening balances, closing balances, and export rows.
- Frontend displays report data and must not recalculate financial truth.
- Every report has a stable report id, documented filters, permission rule, loading state, empty state, error state, print behavior, and export behavior.
- Visual charts are aids only and must use the same filters and backend totals as the report table.
- CSV exports must escape formula-injection values.

Release scope:

- R1: core trading, stock, party, worker, and financial reports with print, export, and practical visual aids.
- R2: saved filters, custom columns, custom report labels, and custom print headers.
- R3: optional plan-based export limits without blocking data access or backup.
- R4: approval, branch, warehouse, and audit review reports.
- R5: export history, reproducible filters, and queued export monitoring.
- R6: report builder and approved chart blocks over approved datasets.
- R7: consolidation, multi-currency, advanced tax, company, branch, and warehouse reports.

## 13. Settings Workflow

Company settings:

- Name
- Address
- Phone
- Logo path
- Currency label

Fiscal year:

- Create fiscal year.
- Set active year.
- Close year.

Tax settings:

- Enable/disable tax.
- Set default tax rate.

Module settings:

- Configure local-shop or enterprise behavior.
- Keep future modules disabled until implemented.

## 14. Backup Workflow

```text
Scheduled backup -> store backup file -> log result -> verify restore periodically -> alert admin on failure
```

R1 docs must include backup and restore commands before production use.

## 15. One-Click Setup and Startup Workflow

R1 local workflow:

```text
User clicks shortcut -> startup script checks environment -> starts required services -> checks health -> opens ERP if ready -> opens readable health report if not ready
```

First-run setup workflow:

```text
Open first-run setup -> create owner account -> set company details -> set fiscal year -> set tax mode -> choose backup folder -> run backup destination test -> show readiness checklist
```

Rules:

- Startup must not silently change business data.
- Setup and readiness scripts need dry-run mode.
- Failed startup must explain the exact failing check.
- Health checks cover app URL, database, migrations, storage, backup folder, queue, scheduler, HTTPS or local URL, and last backup.
- Restore, import, reconciliation, and destructive cleanup are not normal startup actions and require explicit confirmation.
- Startup logs and readiness reports are part of reliability evidence in R5.

Release scope:

- R1: local one-click startup, first-run setup, health page, backup folder check, readable logs.
- R2: setup includes appearance, density, module toggles, print defaults, and saved report defaults.
- R3: optional offline license activation or online subscription connection.
- R4: enterprise setup validates roles, approval defaults, branch or warehouse choices, and admin users.
- R5: readiness report includes restore-test age, certificate expiry, queue status, failed jobs, disk space, and incident contact.
- R6: doctor scripts validate plugins, API integrations, webhooks, and PWA assets.
- R7: setup validates multi-company, currency, tax region, branch, warehouse, and localization settings.

## 16. Import and Export Workflow

Imports:

- Validate file.
- Preview rows.
- Import through a job.
- Write audit logs.
- Report failed rows.

Exports:

- Use current filters.
- Export small reports immediately.
- Queue large reports.
- Keep export history.

## 17. Production Workflow Control Rules

All important workflows must be controllable, explainable, and recoverable.

- Every posting workflow has draft, validation, posting, success, and failure states.
- Every irreversible or high-risk action has confirmation, permission check, audit log, and clear failure message.
- Every queued workflow has status tracking and safe retry behavior.
- Every import has preview and failed-row reporting.
- Every export records filters, user, time, format, and status.
- Every backup records success, failure, file location, size where available, and verification status.
- Every restore requires explicit approval and must never run as part of normal startup.
- Every workflow that changes money, stock, tax, payroll/worker khata, ledger, or settings must be covered by backend tests.
- Handler updates must describe workflow changes as business effects, for example "sales posting now checks stock before saving" instead of only naming code files.
