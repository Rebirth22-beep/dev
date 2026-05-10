# 04 - Database Schema - PostgreSQL

PostgreSQL 18 is the standard database for Al-Ghani ERP.

## 1. Database Rules

- Use PostgreSQL constraints to protect important data.
- Use foreign keys for relationships.
- Use indexes for lookup, filtering, reports, and ledgers.
- Use soft deletes for critical business records.
- Store money as integer paisas.
- Store dates as dates when time is not needed.
- Store timestamps for created, updated, deleted, posted, cancelled, imported, and exported events where relevant.
- Write audit logs for important changes.

## 2. Money Rule

Database:

```text
subtotal_paisas
discount_paisas
tax_paisas
total_paisas
paid_paisas
balance_paisas
```

Frontend display:

```text
Rs 1,250.00
```

Do not store formatted rupee strings in money columns.

## 3. Core Tables

| Table | Purpose |
| --- | --- |
| `roles` | Role names such as Admin, Salesman, Accountant |
| `permissions` | Permission keys used by policies and UI |
| `role_permission` | Many-to-many role permission mapping |
| `users` | Login users |
| `settings` | Company, tax, module, and system settings |
| `fiscal_years` | Accounting periods |
| `chart_of_accounts` | Accounts used for double-entry accounting |
| `parties` | Shared base for customers, suppliers, partners |
| `customers` | Customer-specific details |
| `suppliers` | Supplier-specific details |
| `partners` | Partner-specific details |
| `workers` | Daily wage and monthly salary workers |
| `worker_attendances` | Attendance records |
| `worker_salaries` | Salary and payment records |
| `products` | Product master |
| `product_batches` | Batch-level stock |
| `sale_invoices` | Sales headers |
| `sale_invoice_lines` | Sales line items |
| `purchase_entries` | Purchase headers |
| `purchase_entry_lines` | Purchase line items |
| `sales_returns` | Sales return headers |
| `sales_return_lines` | Sales return line items |
| `purchase_returns` | Purchase return headers |
| `purchase_return_lines` | Purchase return line items |
| `stock_movements` | Immutable stock movement ledger |
| `stock_adjustments` | Manual stock correction headers |
| `stock_alerts` | Low stock alert configuration and status |
| `journal_entries` | Accounting entry headers |
| `journal_entry_lines` | Debit and credit lines |
| `tax_rates` | Configurable tax rates |
| `audit_logs` | Who changed what and when |
| `attachments` | Future document/image attachment metadata |

## 4. Identity Tables

`roles`

- `id`
- `name`
- `slug`
- `description`
- timestamps

`permissions`

- `id`
- `module`
- `action`
- `key`
- `description`
- timestamps

`users`

- `id`
- `name`
- `email`
- `phone`
- `password`
- `role_id`
- `is_active`
- `last_login_at`
- timestamps
- soft deletes

Indexes:

- `users.email` unique
- `roles.slug` unique
- `permissions.key` unique

## 5. Settings and Fiscal Years

`settings`

- `id`
- `group`
- `key`
- `value` as JSON or text
- `type`
- `description`
- timestamps

Important setting groups:

- `company`
- `tax`
- `modules`
- `invoice`
- `stock`
- `accounts`
- `reports`

`fiscal_years`

- `id`
- `name`
- `start_date`
- `end_date`
- `is_active`
- `closed_at`
- timestamps

Rules:

- Only one fiscal year should be active at a time.
- Closed fiscal years should block normal posting unless admin explicitly reopens them.

## 6. Party Tables

`parties`

- `id`
- `type` customer, supplier, partner
- `name`
- `phone`
- `email`
- `address`
- `opening_balance_paisas`
- `opening_balance_type` debit or credit
- `is_active`
- timestamps
- soft deletes

`customers`, `suppliers`, and `partners`

- `id`
- `party_id`
- module-specific fields
- timestamps

Indexes:

- `parties.type`
- `parties.name`
- `parties.phone`
- combined index on `type`, `is_active`

## 7. Worker Tables

`workers`

- `id`
- `name`
- `phone`
- `pay_type` daily or monthly
- `daily_wage_paisas`
- `monthly_salary_paisas`
- `is_active`
- timestamps
- soft deletes

`worker_attendances`

- `id`
- `worker_id`
- `attendance_date`
- `status`
- `notes`
- timestamps

`worker_salaries`

- `id`
- `worker_id`
- `salary_month`
- `amount_paisas`
- `paid_paisas`
- `payment_date`
- `notes`
- timestamps

## 8. Product and Stock Tables

`products`

- `id`
- `name`
- `sku`
- `unit`
- `pack_size`
- `units_per_carton`
- `category`
- `default_sale_price_paisas`
- `default_purchase_price_paisas`
- `low_stock_threshold`
- `is_active`
- timestamps
- soft deletes

`product_batches`

- `id`
- `product_id`
- `batch_number`
- `supplier_batch_number`
- `expiry_date`
- `purchase_entry_id`
- `purchase_entry_line_id`
- `quantity_in`
- `quantity_out`
- `current_quantity`
- `cost_paisas`
- timestamps

`stock_movements`

- `id`
- `product_id`
- `product_batch_id`
- `source_type`
- `source_id`
- `movement_type`
- `quantity_in`
- `quantity_out`
- `balance_after`
- `movement_date`
- `notes`
- `created_by`
- timestamps

R1 stock rule:

- One stock location is assumed.
- Multi-warehouse will add `warehouses`, `warehouse_id`, transfer tables, and warehouse reports later.

## 9. Sales Tables

`sale_invoices`

- `id`
- `invoice_number`
- `bill_book_number`
- `customer_id`
- `party_id`
- `fiscal_year_id`
- `invoice_date`
- `season`
- `payment_type`
- `status` draft, posted, cancelled
- `subtotal_paisas`
- `discount_paisas`
- `taxable_paisas`
- `tax_paisas`
- `total_paisas`
- `paid_paisas`
- `balance_paisas`
- `posted_at`
- `cancelled_at`
- `created_by`
- timestamps
- soft deletes

`sale_invoice_lines`

- `id`
- `sale_invoice_id`
- `product_id`
- `product_batch_id`
- `description`
- `entry_unit` carton, unit, or base
- `entered_quantity`
- `quantity`
- `base_quantity`
- `units_per_carton_snapshot`
- `unit_price_paisas`
- `unit_cost_snapshot_paisas`
- `profit_method_snapshot`
- `discount_paisas`
- `tax_paisas`
- `line_total_paisas`
- timestamps

Sales supporting tables:

`party_product_price_history`

- `id`
- `party_id`
- `product_id`
- `source_type`
- `source_id`
- `unit_price_paisas`
- `last_sold_at`
- timestamps

Rules:

- Product price history supports "last customer price" suggestions in sale entry.
- It is advisory only. Backend invoice posting still recalculates totals from submitted line data.
- Profit snapshots are permission-protected and must never appear on customer-facing print, PDF, export, or WhatsApp output.

## 10. Purchase Tables

`purchase_entries`

- `id`
- `purchase_number`
- `supplier_invoice_number`
- `supplier_invoice_short_reference`
- `supplier_id`
- `party_id`
- `fiscal_year_id`
- `purchase_date`
- `vehicle_number`
- `driver_name`
- `parent_purchase_entry_id`
- `is_partial_shipment`
- `payment_type`
- `status`
- `subtotal_paisas`
- `discount_paisas`
- `taxable_paisas`
- `tax_paisas`
- `total_paisas`
- `paid_paisas`
- `balance_paisas`
- `posted_at`
- `cancelled_at`
- `created_by`
- timestamps
- soft deletes

`purchase_entry_lines`

- `id`
- `purchase_entry_id`
- `product_id`
- `batch_number`
- `supplier_batch_number`
- `expiry_date`
- `entry_unit` carton, unit, or base
- `entered_quantity`
- `quantity`
- `base_quantity`
- `units_per_carton_snapshot`
- `unit_cost_paisas`
- `mrp_paisas`
- `frp_paisas`
- `commission_paisas`
- `expected_sale_price_paisas`
- `discount_paisas`
- `tax_paisas`
- `line_total_paisas`
- timestamps

Rules:

- Supplier invoice values are searchable from supplier ledger and purchase reports.
- Supplier batch numbers are copied to `product_batches` for traceability.
- Expected sale price supports expected-vs-actual profit reporting but is not a posted sale value.
- Partial shipment fields are optional in R1 but reserved so future purchase-order receiving does not require a redesign.

## 11. Return Tables

Sales returns and purchase returns mirror invoice and purchase structures:

- Header table stores party, date, fiscal year, status, totals, posted/cancelled fields.
- Line table stores product, batch, quantity, unit price/cost, tax, and total.
- Return posting must create stock movements and journal entries.

## 12. Accounting Tables

`chart_of_accounts`

- `id`
- `code`
- `name`
- `type` asset, liability, equity, revenue, expense
- `parent_id`
- `is_active`
- timestamps

`journal_entries`

- `id`
- `entry_number`
- `fiscal_year_id`
- `entry_date`
- `source_type`
- `source_id`
- `description`
- `status`
- `posted_by`
- timestamps

`journal_entry_lines`

- `id`
- `journal_entry_id`
- `chart_of_account_id`
- `party_id`
- `debit_paisas`
- `credit_paisas`
- `description`
- timestamps

Rules:

- Every posted journal must balance.
- Source fields connect journals to invoices, returns, adjustments, payments, or salaries.

`payments`

- `id`
- `payment_number`
- `party_id`
- `payment_date`
- `payment_direction` in or out
- `payment_method` cash, bank, adjustment, or other configured method
- `amount_paisas`
- `tax_deducted_paisas`
- `tax_deduction_reason`
- `notes`
- `status`
- `posted_at`
- `cancelled_at`
- `created_by`
- timestamps
- soft deletes

`payment_allocations`

- `id`
- `payment_id`
- `allocatable_type`
- `allocatable_id`
- `allocated_paisas`
- timestamps

Rules:

- Payment allocation is optional. Unallocated payments apply to the party running balance.
- The sum of allocations cannot exceed the payment amount.
- Overpayment remains visible as party credit until allocated or refunded.
- Editing allocation requires permission and audit logging.

## 13. Tax Tables

`tax_rates`

- `id`
- `name`
- `rate_percent`
- `is_default`
- `is_active`
- `starts_at`
- `ends_at`
- timestamps

Rules:

- Tax can be disabled in settings.
- If tax is disabled, tax fields should store zero.
- If tax is enabled, invoice and purchase lines validate tax settings.

## 14. Audit and Attachments

`audit_logs`

- `id`
- `user_id`
- `module`
- `action`
- `auditable_type`
- `auditable_id`
- `old_values`
- `new_values`
- `ip_address`
- `user_agent`
- timestamps

`attachments`

- `id`
- `attachable_type`
- `attachable_id`
- `file_name`
- `file_path`
- `mime_type`
- `size_bytes`
- `uploaded_by`
- timestamps

Attachments are part of the enterprise roadmap but the table can be planned early.

`whatsapp_message_logs`

- `id`
- `template_key`
- `message_text_snapshot`
- `target_party_id`
- `source_type`
- `source_id`
- `generated_by`
- `generated_at`
- timestamps

Rules:

- WhatsApp generation never changes invoices, payments, stock, or ledger records.
- Message snapshots must exclude profit, cost, margin, and internal-only fields.
- The log proves that the ERP generated a message; the actual send happens outside the ERP.

## 15. Index Plan

Add indexes for:

- Invoice numbers
- Purchase numbers
- Dates used in reports
- Party IDs
- Product IDs
- Batch IDs
- Supplier invoice references
- Supplier batch numbers
- Payment allocation source fields
- Fiscal year IDs
- Status fields
- WhatsApp source fields
- Journal source fields
- Audit module/action fields

Report-heavy combined indexes:

- `sale_invoices(fiscal_year_id, invoice_date, status)`
- `purchase_entries(fiscal_year_id, purchase_date, status)`
- `stock_movements(product_id, movement_date)`
- `stock_movements(product_id, movement_date, movement_type)`
- `party_product_price_history(party_id, product_id, last_sold_at)`
- `payments(party_id, payment_date, status)`
- `payment_allocations(allocatable_type, allocatable_id)`
- `whatsapp_message_logs(source_type, source_id)`
- `journal_entries(fiscal_year_id, entry_date)`
- `journal_entry_lines(chart_of_account_id)`
- `journal_entry_lines(party_id)`

Visual analytics note:

- R1 visual analytics should aggregate from normal report tables and indexes.
- Do not create separate chart truth tables in R1.
- R6 or R7 can add materialized views or scheduled aggregate tables for heavy BI if measured performance requires it.

## 16. Future Warehouse Extension

Future warehouse release adds:

- `warehouses`
- `stock_transfer_headers`
- `stock_transfer_lines`
- `warehouse_id` on product batches and stock movements
- warehouse filters in reports
- branch and warehouse permissions

R1 should avoid table names or service names that make this impossible later.

## 17. Production Data Integrity Rules

The database must protect business truth even if a bug reaches the application layer.

Required rules:

- Use foreign keys for all required relationships.
- Use `restrict` deletes for posted financial, stock, sales, purchase, worker, and audit records.
- Use soft deletes for normal master data where old documents must still show names and history.
- Add check constraints for non-negative quantities, non-negative paisa amounts, valid percentages, and valid status values where PostgreSQL can enforce them clearly.
- Store money as integer paisas only. Never store rupee decimals as the source of truth.
- Store operational quantities with a fixed precision numeric type selected during implementation, then use it consistently for purchases, sales, stock, and batch balances.
- Store display document numbers separately from numeric sequence fields where useful for sorting and locking.
- Make posted business document numbers unique per fiscal year and document type.
- Keep `created_by`, `updated_by`, and `deleted_by` where auditability requires knowing the staff member.
- Use `posted_at`, `posted_by`, `cancelled_at`, and `cancelled_by` on posted document tables.
- Audit logs must be append-only from normal application behavior.
- Report queries must use indexed dates, fiscal year ids, status fields, product ids, party ids, worker ids, and account ids.

## 18. Migration Safety Rules

Production migrations must be planned like customer data is already valuable.

Required rules:

- Never run destructive production migrations without a backup and explicit approval.
- Prefer additive migrations: add new nullable columns, backfill safely, then enforce constraints in a later migration when data is clean.
- Large backfills must be chunked or queued so they do not lock the system for a long time.
- Constraint additions must include a data cleanup plan if old rows may violate the new rule.
- Renames and drops must include a rollback plan and deployment note.
- Before release, test migrations on a copy of realistic data where possible.
- After migration, run readiness checks for database connection, migration status, queue, scheduler, storage, backups, and application health.
- Every production migration that changes business data must be mentioned in the Handler update in plain language.
