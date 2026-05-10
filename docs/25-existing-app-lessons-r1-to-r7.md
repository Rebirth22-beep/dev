# 25 - Existing App Lessons R1 to R7

This document captures practical lessons from the existing Al-Ghani ERP app and maps them into the planned R1 to R7 roadmap.

The goal is to keep the useful operational knowledge from the existing app without copying its old structure, old stack, or flat frontend layout into the new product architecture.

## 1. Source Rule

The existing app teaches workflow behavior, user expectations, report behavior, one-click operation, backup safety, and service boundaries.

Do not copy these old implementation choices into the new blueprint unless a task explicitly asks for a legacy compatibility layer:

- Flat `public/app/*.jsx` frontend files
- Page-local API calls
- Raw JSON response shapes
- Inline controller validation
- Owner-only permission shortcuts as the final security model
- MySQL/XAMPP-only deployment as the final production architecture

Do preserve these lessons:

- Daily shop workflows must be fast.
- Dense ERP screens are useful.
- Posting actions need confirmations and audit logs.
- Reports need filters, totals, print, PDF, CSV, permissions, and tests.
- Startup, health checks, backup checks, and restore proof are product features.
- Backend services should own money, stock, ledger, reports, backups, and posting logic.

## 2. R1 - Production Core ERP Lessons

R1 must deliver a real local-shop ERP core.

Frontend lessons:

- Build usable workflow screens first, not decorative landing pages.
- Sales, purchase, returns, journal vouchers, stock, party ledger, cash book, bank book, reports, and settings must be optimized for repeated daily use.
- Use compact tables, clear field order, keyboard-friendly pickers, visible totals, and confirmation dialogs.
- Use shared UI primitives for buttons, inputs, tables, modals, alerts, toasts, empty states, and print/export controls.
- Centralize API access in services and hooks.
- Never show fake business data.
- Every route must handle loading, empty, error, permission, and no-overflow states.

Backend lessons:

- Controllers stay thin.
- Services own posting, stock, ledger, reports, backups, restore, and audit behavior.
- Every posting workflow runs in a database transaction.
- Stock deduction and restoration go through one stock service.
- Document numbers come from a transaction-safe sequence service.
- Backups and restore proof are required before production use.
- Audit logs are required for post, cancel, restore, import, reconciliation, destructive actions, and sensitive settings changes.

Reports lessons:

- Reports are a first-class module.
- Backend owns report totals, opening balances, closing balances, and export data.
- Frontend displays report results and never recalculates financial truth.
- R1 reports must include filters, summaries, table view, print layout, PDF export, CSV or Excel export, permissions, and tests.

One-click setup lessons:

- A non-technical user should be able to start the ERP from a shortcut or installer flow.
- Startup checks must verify app health, database, migrations, storage, backup folder, HTTPS or local URL, and last backup.
- Failed startup must show a readable problem report instead of opening a broken app.
- Setup scripts must support dry-run mode.
- Destructive operations must stay outside one-click startup and require explicit confirmation.

## 3. R2 - Customizable Corporate ERP Lessons

R2 turns the core into a configurable system.

Frontend customization:

- Support density modes such as airy, balanced, and compact.
- Support theme tokens and company branding without breaking layout.
- Allow saved table/report settings where useful.
- Keep appearance settings auditable when they affect print templates or official documents.

Backend customization:

- Module toggles should hide frontend navigation and block disabled backend actions.
- Settings-managed lookup values should cover product categories, pack sizes, cities or areas, seasons, stock thresholds, fiscal year, tax mode, and print settings.
- Custom fields must be metadata-driven, validated, permission-aware, and report-aware.

Reports customization:

- Save report filters.
- Save report column choices.
- Support custom report labels and print headers.
- Keep custom reports behind permissions.

One-click customization:

- First-run setup should collect company name, fiscal year, tax mode, backup destination, owner account, and local URL choice.
- Setup must create safe defaults so the ERP works even if the user skips advanced settings.

## 4. R3 - Monetized Product Layer Lessons

R3 adds licensing or SaaS billing without damaging private ERP mode.

Frontend:

- License, trial, renewal, and plan-limit messages must be clear and non-destructive.
- Expired license states should still allow login, viewing data, backups, and export.

Backend:

- License checks should use middleware or policies, not scattered conditionals.
- Product billing data must stay separate from customer business data.
- Plan limits must be auditable.

Reports:

- Report export limits can be plan-controlled if monetization is enabled.
- Billing reports for the software operator are separate from the customer's ERP reports.

One-click:

- Offline license activation and renewal should work for local installations.
- The local installer must not require SaaS mode.

## 5. R4 - Enterprise Controls Lessons

R4 adds corporate controls.

Frontend:

- Approval queues need clear status, approver, reason, and audit trail views.
- High-risk screens must show irreversible action warnings.
- Attachments and barcode labels become normal workflow tools.

Backend:

- Approval workflows should intercept service `post` methods before stock or ledger side effects.
- Role permissions must cover view, create, update, delete, post, cancel, approve, export, restore, and settings actions.
- Branch and warehouse filters should be added through services and repositories, not page-only filters.

Reports:

- Reports must respect branch, warehouse, role, and approval visibility.
- Enterprise users need audit review reports.

One-click:

- Enterprise installations need environment validation, certificate checks, backup checks, and admin readiness reports before go-live.

## 6. R5 - Reliability and Compliance Maturity Lessons

R5 proves that the ERP can be trusted.

Frontend:

- Error screens should explain what failed and what the user can safely do next.
- Long exports and imports need visible job status.

Backend:

- Backup restore verification must compare row counts or checksums where practical.
- Health checks must be safe for the requesting role.
- Audit logs must be searchable and exportable for review.
- Security-sensitive actions need rate limits and evidence logs.

Reports:

- Report exports must be reproducible from saved filters.
- CSV exports must escape formula-injection values.
- Large reports should use queued jobs and export history.

One-click:

- Startup logs, readiness reports, failed-backup alerts, certificate expiry checks, and restore-test reminders become reliability evidence.

## 7. R6 - Platform and Ecosystem Lessons

R6 turns the ERP into a platform.

Frontend:

- Mobile or PWA support should preserve fast entry but may simplify dense tables.
- Plugin pages must use the same UI primitives and permission system.

Backend:

- Public APIs, webhooks, and integrations must reuse existing services and policies.
- Report builder and AI-assisted reporting must not bypass permissions or audit rules.

Reports:

- Report builder becomes a controlled layer over approved datasets.
- Exports can become asynchronous jobs with downloadable history.

One-click:

- Installer and doctor scripts should support local, Docker, and production modes.
- Plugin compatibility checks belong in readiness tooling.

## 8. R7 - Global and Advanced ERP Lessons

R7 adds advanced enterprise and regional capabilities.

Frontend:

- Multi-company, multi-branch, multi-warehouse, multi-currency, and advanced tax must be visible through clear selectors and context labels.
- Localization should be planned without mixing languages in code keys or API contracts.

Backend:

- Company, branch, warehouse, currency, and tax-region context must be enforced server-side.
- Ledger and stock services must remain the source of truth.

Reports:

- Reports must support company, branch, warehouse, currency, tax region, fiscal period, and consolidation filters.
- Global reporting needs exchange-rate and tax-region auditability.

One-click:

- Advanced deployments need migration checks, data validation checks, backup restore proof, and rollback instructions for every release.

## 9. Cross-Release Acceptance Checklist

Every release should answer these questions:

- Did frontend workflow speed improve or stay stable?
- Are dense daily-use screens still readable?
- Are reports permission-safe, filter-safe, and export-safe?
- Are backend services still the source of truth?
- Are posting workflows atomic?
- Are backups and restore proof current?
- Does one-click startup or deployment explain failures clearly?
- Are logs, smoke checks, and release notes updated?
- Are new customization, monetization, enterprise, or platform features disabled safely until implemented?

## 10. What Not To Copy From Existing Apps

Existing projects can teach workflows, screens, and user habits, but weak technical patterns must not be copied.

Do not copy:

- Flat files that mix UI, database, and business rules together.
- Frontend calculations as final accounting truth.
- Report SQL copied into pages.
- Hardcoded permissions.
- Hardcoded customer names, paths, dates, or credentials.
- Manual framework skeleton files when official scaffolding should create them.
- Startup scripts that silently change business data.
- Exports that ignore permissions or filters.
- Backups that are created but never restore-tested.

Keep the useful lessons, then rebuild them through the planned Laravel, React, PostgreSQL, Redis, Docker, GitHub, and testing structure.
