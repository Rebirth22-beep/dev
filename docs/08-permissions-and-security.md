# 08 - Permissions and Security

Security must be enforced on the backend. Frontend checks only improve user experience.

## 1. Roles

| Role | Main access |
| --- | --- |
| Admin | Full access to all modules, settings, users, roles, reports |
| Salesman | Sales, customers, suppliers lookup, product lookup, stock lookup, limited worker access if enabled |
| Accountant | Accounts, ledgers, reports, partners, worker khata, fiscal year reports |

## 2. Permission Key Format

Use this format:

```text
module.action
```

Examples:

- `sale_invoices.view`
- `sale_invoices.create`
- `sale_invoices.update`
- `sale_invoices.post`
- `sale_invoices.cancel`
- `sale_invoices.whatsapp`
- `reports.export`
- `reports.visuals`
- `reports.financial`
- `backups.create`
- `backups.restore`
- `settings.update`

## 3. Core Permission Groups

Sales:

- `sale_invoices.view`
- `sale_invoices.create`
- `sale_invoices.update`
- `sale_invoices.post`
- `sale_invoices.cancel`
- `sale_invoices.print`

Purchases:

- `purchase_entries.view`
- `purchase_entries.create`
- `purchase_entries.update`
- `purchase_entries.post`
- `purchase_entries.cancel`
- `purchase_entries.print`

Stock:

- `products.view`
- `products.create`
- `products.update`
- `products.delete`
- `stock.view`
- `stock_adjustments.create`
- `stock_adjustments.post`
- `stock.batch_override`

Parties:

- `customers.manage`
- `suppliers.manage`
- `partners.manage`
- `party_ledgers.view`

Payments:

- `payments.view`
- `payments.create`
- `payments.post`
- `payments.cancel`
- `payments.allocate`
- `payments.tax_deduct`

Accounts:

- `accounts.view`
- `journal_entries.view`
- `reports.financial`

Reports:

- `reports.view`
- `reports.export`
- `reports.visuals`
- `reports.financial`
- `reports.customize`

Messaging:

- `messages.whatsapp.generate`
- `messages.whatsapp.view_log`

Settings:

- `users.manage`
- `roles.manage`
- `settings.update`
- `fiscal_years.manage`
- `tax.manage`

Operations:

- `health.view`
- `readiness.view`
- `backups.create`
- `backups.verify`
- `backups.restore`
- `imports.run`
- `reconciliation.run`

## 4. Default Role Matrix

| Permission area | Admin | Salesman | Accountant |
| --- | --- | --- | --- |
| Dashboard | yes | yes | yes |
| Sales invoices | yes | yes | view optional |
| Purchase entries | yes | optional | yes |
| Sales returns | yes | yes | view optional |
| Purchase returns | yes | optional | yes |
| Customers | yes | yes | view |
| Suppliers | yes | yes | view |
| Party ledger | yes | limited | yes |
| Payments | yes | receipt only optional | yes |
| Worker khata | yes | optional | yes |
| Partners | yes | no | yes |
| Products | yes | yes | view |
| Batches | yes | yes | view |
| Stock alerts | yes | yes | view |
| Stock adjustments | yes | no by default | optional |
| Accounts | yes | no | yes |
| Reports | yes | limited | yes |
| Settings | yes | no | no |

## 5. Backend Security Rules

- All protected routes use Sanctum auth.
- Controllers call `authorize(...)` or Form Requests authorize actions.
- Policies must check role/permission, not frontend flags.
- Admin bypass can exist only in policies.
- Rate limiting applies to login.
- Passwords are hashed by Laravel.
- API errors must not leak stack traces in production.
- Secrets must stay in `.env`, never in code or docs.
- Report catalog and report exports must be filtered by backend permissions.
- Report visual endpoints and analytics drilldowns must be filtered by backend permissions.
- Financial charts require the same financial permission as financial table reports.
- External telemetry, if enabled, must scrub sensitive business data and must not send full invoices, ledgers, report exports, passwords, tokens, or private notes.
- Private ERP mode must work with telemetry disabled.
- Restore, import, reconciliation, and destructive cleanup require explicit confirmation and audit logs.
- One-click startup may check status and start services, but must not perform destructive actions.

## 6. Frontend Security Rules

- Hide navigation items the user cannot access.
- Show permission denied pages when a restricted page is reached.
- Do not trust hidden buttons as security.
- Always handle `401` by redirecting to login.
- Always handle `403` with a clear permission message.

## 7. Audit Log Rules

Audit these actions:

- Login failure where useful
- Create, update, delete users
- Create, update, delete parties
- Create, update, post, cancel invoices
- Create, update, post purchases
- Create and post returns
- Stock adjustments
- Settings changes
- Fiscal year open/close
- Tax setting changes
- Exports and imports
- Backup success/failure

Audit fields:

- user
- module
- action
- record type
- record id
- old values
- new values
- IP address
- user agent
- timestamp

## 8. Data Protection Rules

- Use HTTPS in production.
- Use secure cookies/settings where applicable.
- Keep database passwords out of Git.
- Backups must be protected.
- Uploaded files must be validated by type and size.
- Use server-side validation even when frontend validation exists.

## 9. Production Security Checklist

- `APP_ENV=production`
- `APP_DEBUG=false`
- Strong `APP_KEY`
- Strong database password
- Redis not exposed publicly
- PostgreSQL not exposed publicly
- Nginx serves HTTPS
- Firewall allows only required ports
- Backups are tested
- Admin default password is changed
- Logs are rotated
- Failed login protection is enabled
- Admin token/session revocation is tested
- Upload validation is tested where uploads are enabled
- Audit log retention is defined

## 10. Production Identity And Access Hardening

Security must be strong enough for real business records, staff mistakes, and corporate customers.

Required rules:

- Require strong passwords for admin and owner accounts.
- Support password reset through a safe, time-limited token flow when email is configured.
- Rate-limit login, password reset, and sensitive admin actions.
- Lock or slow repeated failed login attempts without permanently locking out a legitimate business owner.
- Plan optional multi-factor authentication for owner/admin roles before enterprise rollout.
- Expire inactive sessions according to company settings.
- Revoke tokens on password change, role change, staff deactivation, and suspected compromise.
- Keep default owner/admin creation limited to setup or explicit admin action.
- Review active admins before production release and after staff changes.
- Apply least privilege to database, Redis, deployment users, GitHub tokens, and server access.
- Validate uploads by type, size, extension, and server-side inspection where available.
- Store uploads outside public paths unless a controlled download route is used.
- Keep audit logs protected from normal user edits and deletes.
- Define retention rules for audit logs, backups, exports, support files, and uploaded documents.
- Document a simple security incident process: contain access, preserve logs, rotate secrets, restore if needed, notify affected people, and record follow-up actions.
