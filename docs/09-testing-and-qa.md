# 09 - Testing and QA

Testing protects the ERP from stock, ledger, permission, and reporting mistakes.

Production testing also protects company reputation. Test plans must cover usability, appearance states, security, reliability, customization, licensing if enabled, backups, and support workflows.

## 1. Testing Goals

- Confirm critical workflows work.
- Prevent stock from becoming wrong.
- Prevent journals from becoming unbalanced.
- Prevent unauthorized access.
- Keep frontend pages stable.
- Ensure reports match filters.
- Ensure report visuals match backend report totals and filters.

## 2. Backend Test Types

Feature tests:

- Test full HTTP request workflows.
- Cover auth, permissions, posting, reports, settings.

Unit tests:

- Test services and helpers.
- Cover money conversion, journal balancing, stock availability, report filters.

Database tests:

- Confirm migrations run.
- Confirm seeders create roles, permissions, chart of accounts, fiscal year, and admin user.

## 3. Frontend Test Types

Component tests:

- Shared UI states.
- Forms.
- Data tables.
- Modals.
- Page guards.

Recommended tools:

- Vitest for unit and component tests.
- React Testing Library for user-facing component behavior.
- MSW for API mocking.
- Playwright for browser workflows.
- axe-core for automated accessibility checks.

Integration tests:

- Page loads data through mocked service or API.
- Form submit success and error handling.
- Role-based sidebar behavior.

Manual browser checks:

- Key workflows.
- Responsive layout.
- Print layout.
- No overlapping UI text.

## 4. Backend Required Scenarios

Auth:

- Login succeeds with valid credentials.
- Login fails with invalid credentials.
- Logout revokes token.
- Current user returns role and permissions.

Permissions:

- Admin can access settings.
- Salesman cannot access financial reports.
- Accountant cannot update system settings.
- Unauthenticated requests return `401`.
- Forbidden requests return `403`.

Sales:

- Create sale draft.
- Cash sale can post without a customer only when allowed by settings.
- Credit sale requires party/customer.
- Bill Book number is stored as a manual reference and does not replace generated invoice number.
- Carton/unit entry converts to base-unit quantity.
- Last party price is shown as a suggestion only.
- Manual batch override requires permission and audit logging.
- WhatsApp message generation after posting does not change invoice, stock, payment, or ledger records.
- Update sale draft.
- Post sale invoice.
- Sale posting deducts stock.
- Sale posting creates balanced journal entry.
- Posted sale cannot be edited.
- Cancelled sale creates reversal records.

Purchases:

- Create purchase draft.
- Supplier invoice reference is searchable after save/post.
- Supplier batch number and expiry copy to product batch traceability.
- Carton/unit entry converts to base-unit quantity.
- Expected sale rate is stored for expected-vs-actual reporting but does not post as a sale.
- Missing supplier short reference warns or blocks according to settings.
- Post purchase.
- Purchase posting increases stock.
- Purchase posting creates balanced journal entry.

Returns:

- Sales return cannot exceed original quantity.
- Sales return restocks product.
- Purchase return cannot exceed available stock.
- Purchase return reduces stock.

Stock:

- Stock adjustment requires reason.
- Stock adjustment cannot make stock negative.
- Low stock alert appears when threshold is crossed.

Accounts:

- Journal entry must balance.
- Trial balance debit equals credit.
- General ledger date filter works.
- Party ledger opening and closing balances are correct.
- Payment allocation cannot exceed payment amount.
- Overpayment remains visible as party credit.
- Supplier tax deduction requires configured account and reason.

Reports:

- Sales report filters by date and status.
- Purchase report filters by supplier.
- Stock report filters by product.
- Export uses same filters as visible report.
- Report totals are returned by backend and match expected ledger or stock data.
- Financial reports include correct opening and closing balances.
- CSV export escapes formula-like values.
- Large report export creates a background job when configured.

Operations:

- Machine readiness check detects installed and missing tools.
- Dependency bootstrap asks before installing system software.
- Health check reports app, database, migrations, storage, backup folder, queue, scheduler, and app URL status.
- Backup command creates a backup record.
- Restore verification can read expected row counts or checksums.
- One-click startup dry run reports clear pass/fail checks without mutating business data.

## 5. Frontend Required Scenarios

Shared UI:

- Button loading state.
- Data table loading, empty, error, and data states.
- TanStack Table column visibility, sorting, and pagination states.
- Virtual table renders large lists without rendering every row.
- Radix-backed dialog, dropdown, select, tabs, tooltip, checkbox, and switch behavior remains keyboard accessible.
- Confirm dialog confirm/cancel behavior.
- Money input converts values correctly.

Auth:

- Login validation.
- Auth guard redirects guest.
- Permission guard blocks restricted page.

Trading:

- Sales invoice form adds/removes lines.
- Sales invoice totals update correctly.
- Unit/carton selector keeps the display clear while backend receives base-unit quantity.
- Product picker shows stock, batch/expiry, default sale price, and last party price states.
- WhatsApp action shows generated text and blocked-template errors.
- Post button asks confirmation.
- API validation errors appear beside fields.

Payments:

- Payment form shows party balance and open documents.
- Allocation table blocks over-allocation.
- Overpayment preview is visible before post.
- Posted payment cannot be silently edited.

Reports:

- Filters trigger refetch.
- Print button opens print layout.
- Export button calls export service.
- Report catalog hides reports the user cannot access.
- Report table handles loading, empty, error, no-data, and permission states.
- Report charts handle loading, empty, error, no-data, drilldown, and permission states.
- Report charts use the same filters as report tables.
- Financial chart routes are blocked for users without financial report permission.
- Export button shows working, success, failure, and blocked states.
- Long-running export status is visible when background exports are enabled.

One-click and first-run:

- Setup wizard collects owner account, company details, fiscal year, tax mode, and backup folder.
- Startup failure opens a readable readiness or health report.
- Shortcut flow does not run restore, import, reconciliation, or destructive cleanup.

Settings:

- Admin can see settings tabs.
- Non-admin cannot see settings route/sidebar item.

## 6. Acceptance Checklist Per Module

Backend:

- Routes exist.
- Controller methods exist.
- Requests validate input.
- Policies protect actions.
- Services own workflow.
- Resources shape output.
- Tests cover success and failure.

Frontend:

- Route exists.
- Sidebar item exists if applicable.
- Page file exists.
- Service methods exist.
- Hook exists.
- Loading, empty, error, permission states exist.
- Basic tests or manual QA steps exist.

Docs:

- The module is documented in the relevant blueprint.
- Any new permission is added to permissions docs.
- Any new table is added to database docs.
- Any new endpoint is added to API docs.

## 7. Manual QA Flow Before Release

1. Login as Admin.
2. Create customer, supplier, product, and worker.
3. Create and post purchase.
4. Confirm stock increased.
5. Create and post sale.
6. Confirm stock decreased.
7. View customer ledger.
8. View supplier ledger.
9. View general ledger and trial balance.
10. Print invoice.
11. Export sales report.
12. Open report analytics and confirm charts match the selected report filters.
13. Login as Salesman and confirm financial reports and financial charts are blocked.
14. Login as Accountant and confirm settings are blocked.
15. Create backup and verify restore instructions.
16. Run one-click startup or dry-run startup check.
17. Open readiness report and confirm failures are understandable.

## 8. CI Checks

CI/CD governance is defined in `docs/29-github-ci-cd-and-repository-governance.md`.

Backend CI:

- Install composer dependencies.
- Copy test env.
- Run migrations.
- Run seeders where needed.
- Run `php artisan test`.
- Use PostgreSQL and Redis test services where needed.
- Never connect CI to production database or production Redis.

Frontend CI:

- Install npm dependencies.
- Run lint.
- Run tests.
- Run build.
- Run accessibility checks where configured.
- Use `npm ci` when lockfile exists.

Deployment CI:

- Build Docker images.
- Run smoke checks.
- Deploy only after tests pass.
- Use staging and production GitHub environments.
- Require production approval where available.
- Upload safe test/deployment artifacts only.

Security CI:

- Run CodeQL or approved code scanning where available.
- Run dependency review where available.
- Run Dependabot security update checks through GitHub settings and `.github/dependabot.yml`.

Required GitHub checks before merge:

- Backend tests.
- Frontend tests.
- Frontend build.
- Docker build.
- Code scanning where available.
- Dependency review where available.
- Smoke check for release/deployment branches.

## 9. Product Trust Checks

Before a production release, verify:

- Appearance settings do not break layout.
- Theme contrast remains readable.
- Custom fields validate correctly.
- Report exports match visible filters.
- Report visuals match visible filters and backend totals.
- Permission restrictions work from backend.
- License or plan limits work if monetization is enabled.
- Backup and restore instructions are current.
- One-click startup and first-run setup instructions are current.
- Machine readiness and dependency bootstrap instructions are current.
- GitHub branch protection, required checks, PR template, issue templates, CODEOWNERS, Dependabot, CodeQL, environments, and deployment approvals are current.
- Health and readiness checks are readable by a non-technical operator.
- Incident runbooks exist for critical services.
- Release notes are written.

Performance and experience checks:

- Route-level lazy loading works for heavy modules.
- Product and party lookup typing remains responsive.
- Report filter changes do not freeze the UI.
- Large report tables use pagination or virtualization.
- Reduced-motion preference is respected.
- Optional telemetry does not leak sensitive business data.

## 10. Production Release Gate Matrix

A release is not production-ready until these gates are checked together.

| Gate | Required Proof |
| --- | --- |
| Build | Backend dependencies install, frontend dependencies install, frontend build passes, Docker images build. |
| Automated tests | Backend feature/unit tests pass, frontend component tests pass, critical Playwright workflows pass. |
| Database | Migrations run on test data, rollback plan exists, destructive migration approval exists if needed. |
| Security | `APP_DEBUG=false`, secrets are not committed, auth and permissions pass tests, security scans are reviewed. |
| Money and stock | Posting, cancellation, returns, stock movement, and journal balance tests pass. |
| Reports | Table reports, visual reports, filters, totals, exports, and permissions match. |
| Backup and restore | Backup job succeeds and restore verification reads expected data. |
| Performance | Large tables, lookups, reports, charts, and exports stay within agreed limits. |
| Accessibility | Keyboard flow, labels, focus, contrast, and reduced motion are checked. |
| Deployment | Staging smoke checks pass, production approval is recorded, rollback path is ready. |
| Handler readiness | Handler receives plain-language summary, known risks, test result summary, and next steps. |

If any gate fails, the release must be marked blocked with a simple explanation and a clear next action.
