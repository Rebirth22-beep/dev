# 12 - Enterprise Roadmap

Al-Ghani ERP should start simple and grow like an enterprise system. This roadmap prevents the R1 production core from becoming too complex while keeping the design ready for scale.

For the complete release roadmap, use `docs/21-release-roadmap-r0-to-r7.md`.

## 1. Configuration Philosophy

The ERP should support modes:

| Mode | Purpose |
| --- | --- |
| Local shop | Simple one-location business |
| Growing business | More reporting, controls, users, and imports |
| Enterprise | Branches, warehouses, approvals, attachments, BI, advanced workflows |

R1 defaults to local shop mode.

## 2. R1 Enterprise-Ready Foundations

Include these in R1:

- Roles and permissions
- Audit logs
- Fiscal years
- Configurable tax
- Module settings
- PostgreSQL schema with clear relationships
- Redis queues for exports and imports
- Backup and restore plan
- Print/export structure
- Service-based backend workflows
- Reusable frontend components

## 3. R4 - Approvals

Future approval workflows:

- Sales invoice approval before posting
- Purchase approval before posting
- Stock adjustment approval
- High-value transaction approval
- Role-based approval limits

Tables to add later:

- `approval_workflows`
- `approval_steps`
- `approval_requests`
- `approval_actions`

Design note:

- Current services should expose clear `post` methods so approvals can intercept posting later.

## 4. R4 - Attachments

Future attachment use cases:

- Supplier bill photos
- Customer documents
- Product images
- Payment receipts
- Worker documents

R1 can plan `attachments` metadata, but full UI can wait.

## 5. R4 - Barcode Labels

Future barcode use cases:

- Product labels
- Batch labels
- Stock receiving labels
- Invoice scanning

Design note:

- Products should include SKU.
- Batches should include batch number.
- Print system should be reusable.

## 6. R7 - Multi-Warehouse

Future warehouse features:

- Warehouse master
- Stock by warehouse
- Warehouse transfer
- Warehouse adjustment
- Warehouse reports
- Warehouse permissions

Future tables:

- `warehouses`
- `stock_transfer_headers`
- `stock_transfer_lines`

Fields to add later:

- `warehouse_id` on product batches
- `warehouse_id` on stock movements

R1 rule:

- Do not force warehouse selection on every sale or purchase.

## 7. R7 - Multi-Branch

Future branch features:

- Branch master
- Users assigned to branches
- Branch-specific invoices
- Branch-specific stock
- Consolidated reports

Future tables:

- `branches`
- `branch_user`

Design note:

- Use service boundaries now so branch filters can be added later.

## 8. R6 - Advanced BI and Dashboards

Future BI features:

- Sales trends
- Product profitability
- Customer aging
- Supplier aging
- Worker cost analysis
- Inventory aging
- Cash flow forecast
- Partner profit sharing reports

Design note:

- Keep report filters centralized in R1.
- Keep report query logic in `ReportService`.
- Follow `docs/27-visual-analytics-and-reporting.md` for chart components, analytics APIs, permissions, drilldowns, and advanced BI growth.
- R1 may include simple dashboard/report visual aids; R6 expands those into configurable BI dashboards.

## 9. R6 - Notifications

Future notifications:

- Low stock alerts
- Payment reminders
- Overdue receivables
- Backup failures
- Approval requests
- Export completed

Channels:

- In-app notifications
- Email
- SMS or WhatsApp later if approved

## 10. R6 - Advanced Imports

Future import types:

- Products
- Customers
- Suppliers
- Opening stock
- Opening balances
- Chart of accounts

Rules:

- Preview before import.
- Validate rows.
- Show failed rows.
- Run large imports in background jobs.
- Write audit logs.

## 11. R7 - Advanced Accounting

Future accounting:

- Payment vouchers
- Receipt vouchers
- Expense vouchers
- Bank accounts
- Bank reconciliation
- Partner profit sharing
- Closing entries

Design note:

- `JournalService` must stay central.

## 12. Roadmap Acceptance Rule

Do not implement roadmap features until:

- Core sales, purchase, stock, and ledger workflows are stable.
- Tests cover posting and reports.
- Backups and restore are proven.
- User confirms the next enterprise feature priority.

## 13. Enterprise Production Rules

Enterprise features must be added without weakening the small-shop core.

- Every enterprise feature needs a module toggle or permission boundary.
- New approval, branch, warehouse, BI, notification, import, or accounting features must reuse existing services and policies.
- Enterprise filters must be enforced on the backend, not only in the frontend.
- Enterprise reports must reconcile to the same accounting and stock truth as R1 reports.
- New enterprise data tables must include migration, rollback, seed, permission, audit, API, frontend, and test plans.
- Existing customers must be able to keep using simple local-shop mode after enterprise features are added.
- Handler summaries must explain whether a feature affects current daily work or is only planned for later.
