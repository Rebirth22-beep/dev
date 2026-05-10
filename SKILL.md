# Al-Ghani ERP - Project Rules

This file is the first source of truth for every human developer or AI assistant working on this project.
Read it before writing code, creating files, changing architecture, or generating implementation plans.

## 1. Project Identity

- Product name: Al-Ghani ERP
- Project type: Agricultural, trading, inventory, accounting, and operations ERP
- Product ambition: production-grade, customizable business software for local shops, growing traders, and reputation-conscious companies
- Repository root: `E:\dev\al-ghani-erp`
- Root rule: `frontend/`, `backend/`, `docker/`, `docs/`, and `.github/` live directly inside this folder. Do not create an extra `al-ghani-erp/` wrapper folder.
- Operations rule: `scripts/` lives directly inside this folder for local one-click setup, health checks, readiness reports, and release smoke scripts.
- Legacy/source recap files, including `AlGhani_ERP_Complete_Recap.md` and `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md`, can be used for business requirements and workflow lessons only. They do not override the current Laravel/React/PostgreSQL/Redis plan.
- `CLAUDE.md` is an AI instruction mirror for other tools. This `SKILL.md` remains the source of truth for Codex behavior.
- Target users: Admin, Salesman, Accountant, and future enterprise operators
- Language rule: all code, comments, variable names, labels, UI text, reports, and documentation must be in English only.
- Beginner rule: code and docs must be readable by an absolute beginner. Use clear names, small files, simple flow, and short explanations.

## 2. Standard Technology Stack

| Layer | Standard |
| --- | --- |
| Backend framework | Laravel 13 |
| Backend language | PHP 8.4 |
| API style | REST API under `/api/v1` |
| Authentication | Laravel Sanctum token auth |
| Database | PostgreSQL 18 |
| Cache and queues | Redis 8 |
| Frontend framework | React 19 |
| Frontend build tool | Vite 8 |
| Frontend language | JavaScript JSX first, TypeScript migration later |
| Routing | React Router |
| Styling | Tailwind CSS v4 |
| Accessible primitives | Radix UI Primitives wrapped by custom components |
| Icons | Lucide icons through `frontend/src/components/ui/AppIcon.jsx` |
| Animation | Motion from `motion/react` through shared wrappers |
| Visual analytics | Recharts for standard charts; Apache ECharts later for advanced BI |
| Tables and datagrids | TanStack Table |
| Large list rendering | TanStack Virtual |
| Global frontend state | Zustand |
| Server state | TanStack React Query |
| Forms | React Hook Form |
| Frontend validation | Zod |
| HTTP client | Axios through one configured instance |
| Date utilities | date-fns |
| Frontend tests | Vitest, React Testing Library, MSW, Playwright, axe-core |
| Optional observability | Sentry or private equivalent through an `errorReporter` abstraction |
| Local development | Docker Compose |
| Production target | Docker Compose on VPS with Nginx and HTTPS |

## 3. Repository Layout

```text
E:\dev\al-ghani-erp/
|-- ERP_MASTER_PLAN.md
|-- SKILL.md
|-- DIRECTORY_STRUCTURE.md
|-- README.md
|-- .env.example
|-- docker-compose.yml
|-- docker-compose.prod.yml
|-- frontend/
|-- backend/
|-- docker/
|-- scripts/
|-- docs/
`-- .github/
```

Planning docs live under `docs/`. Application code is created later inside `frontend/` and `backend/`.

## 4. Core Architecture Rules

- Keep the code centralized, reusable, maintainable, scalable, and beginner-readable.
- Follow DRY. Do not repeat UI, API calls, validation, formatting, permissions, money conversion, report filters, workflow rules, or route definitions.
- Appearance, business logic, customization, monetization, reliability, and support must be planned before production app code is written.
- The AI must read the relevant product planning document before implementing a module, not only the technical file tree.
- The AI must read `docs/25-existing-app-lessons-r1-to-r7.md` before implementing frontend workflows, backend services, reports, setup, deployment, or readiness tooling.
- The AI must read `docs/26-machine-readiness-and-dependency-bootstrap.md` before installing dependencies, running builds, running tests, starting services, or creating setup scripts.
- The AI must read `docs/27-visual-analytics-and-reporting.md` before implementing dashboard charts, report visuals, analytics pages, chart exports, or chart API endpoints.
- The AI must read `docs/28-frontend-stack-optimization-and-customer-experience.md` before changing frontend frameworks, frontend libraries, table behavior, routing, accessibility primitives, telemetry, feature flags, or customer personalization.
- The AI must read `docs/29-github-ci-cd-and-repository-governance.md` before branch, commit, pull request, GitHub Actions, CI, release, deployment approval, Dependabot, CodeQL, or repository governance work.
- The AI must read `docs/30-handler-communication-and-task-reporting.md` before starting implementation work, long-running tasks, setup, dependency installation, GitHub work, deployment, or any task that needs status reporting.
- Handler communication rule: before starting, during major steps, when blocked, and when finished, explain status in simple non-technical language so the Handler stays up to date.
- Pages compose screens. Pages do not contain API details, repeated calculations, or backend workflow rules.
- Frontend network calls go only through `frontend/src/services`.
- Frontend reusable UI belongs in `frontend/src/components`.
- Frontend reusable logic belongs in `frontend/src/hooks`, `frontend/src/utils`, `frontend/src/services`, or `frontend/src/constants`.
- Frontend global state belongs in Zustand stores only when it is truly shared across pages.
- Frontend server data belongs in React Query hooks.
- Backend controllers stay thin. They validate, authorize, call a service, and return a resource.
- Backend business workflow logic belongs in `backend/app/Services`.
- Backend reusable query logic belongs in repositories when it is shared or complex.
- Backend validation belongs in Laravel Form Request classes.
- Backend API output belongs in Laravel Resource classes and shared response helpers.
- Backend authorization belongs in Policies and controller `authorize(...)` calls.
- Database writes that create, update, delete, post, cancel, import, or export important records must write audit logs.
- Critical business models use soft deletes.
- Use database transactions for workflows that touch stock, ledgers, invoices, payments, or audit logs.
- Treat one-click startup, first-run setup, health checks, readiness reports, backup checks, and restore proof as product features.
- Check machine readiness before project bootstrap. If dependencies are missing, explain them and ask approval before downloading or installing system software.
- Project scaffolding rule: when starting real application code, use official scaffolding commands instead of hand-writing framework skeleton files. Use Composer or the official Laravel installer for Laravel, and npm/Vite scaffolding for the React frontend.
- Do not manually create the initial Laravel framework files, Vite app skeleton, `vendor/`, or `node_modules/`.
- Token budget rule: read only the required docs and sections for the task, use `rg` to locate relevant content, avoid pasting large files back into chat, and summarize decisions instead of repeating full documents.
- Handler update rule: summaries must explain what changed, why it matters, what was verified, what was not done, and the next useful step.

## 5. ERP Configuration Rule

The ERP must work for a local shop first and scale toward enterprise use later.

- R1 production core supports one company, one stock location, batch tracking, configurable tax, roles, reports, and audit logs.
- Enterprise features are planned as configurable modules or later phases.
- Multi-branch and multi-warehouse are later release features. R1 must leave clear extension points but must not force warehouse complexity on small shops.
- Features such as approvals, attachments, barcode labels, BI dashboards, and advanced exports are planned in the enterprise roadmap.
- Customization must use settings, design tokens, metadata, templates, and permissions instead of hardcoded one-off code.
- Monetization and licensing must be optional so the same codebase can run as a private ERP or a sold product.

## 6. Money, Tax, and Accounting Rules

- Store all money as integer paisas in the database.
- Display rupees only at the UI, print, report, and export edges.
- Never store formatted money strings in database money columns.
- Tax must be configurable. Invoices must work with tax disabled or enabled.
- Ledger posting must use double-entry accounting.
- Journal entries must remain balanced: total debit paisas must equal total credit paisas.
- Posted invoices should not be edited directly. Use cancel/reversal/return workflows.

## 7. Naming Conventions

| Context | Rule | Example |
| --- | --- | --- |
| React components | PascalCase | `SaleInvoiceForm.jsx` |
| React hooks | camelCase with `use` prefix | `useSaleInvoice.js` |
| React pages | PascalCase with `Page` suffix | `SalesInvoicePage.jsx` |
| Frontend services | camelCase with `Service` suffix | `saleInvoiceService.js` |
| Zustand stores | camelCase with `Store` suffix | `authStore.js` |
| Laravel controllers | PascalCase with `Controller` suffix | `SaleInvoiceController.php` |
| Laravel models | PascalCase singular | `SaleInvoice.php` |
| Laravel migrations | timestamp plus snake_case table name | `2026_01_01_000001_create_sale_invoices_table.php` |
| Laravel requests | PascalCase with `Request` suffix | `StoreSaleInvoiceRequest.php` |
| Laravel resources | PascalCase with `Resource` suffix | `SaleInvoiceResource.php` |
| Laravel services | PascalCase with `Service` suffix | `StockLedgerService.php` |
| Laravel policies | PascalCase with `Policy` suffix | `SaleInvoicePolicy.php` |
| Database tables | snake_case plural | `sale_invoices` |
| Database columns | snake_case | `party_id`, `created_at` |
| Environment variables | UPPER_SNAKE_CASE | `DB_HOST` |

## 8. API Contract Rules

- API base prefix is `/api/v1`.
- Success envelope:

```json
{ "success": true, "data": {}, "message": "...", "meta": {} }
```

- Error envelope:

```json
{ "success": false, "message": "...", "errors": {} }
```

- List endpoints include pagination metadata in `meta`.
- Use correct HTTP status codes: `200` success, `201` created, `204` deleted, `400` bad request, `401` unauthenticated, `403` forbidden, `404` not found, `409` conflict, `422` validation error.
- Filters, sorting, searching, and pagination must use consistent parameter names.

## 9. Roles and Permissions

| Role | R1 production core access |
| --- | --- |
| Admin | Full access |
| Salesman | Sales invoices, customers, suppliers, products, stock lookup, worker khata lookup where allowed |
| Accountant | Accounts, ledgers, reports, partners, worker khata, fiscal-year reports |

- Backend policies enforce security.
- Frontend role checks only hide UI. They are not security.
- Every new module must define permission keys before implementation.

## 10. Frontend Rules

- Use custom reusable components in `frontend/src/components/ui`.
- Follow `docs/14-frontend-appearance-and-ux.md` and `docs/22-design-system-and-theme-tokens.md` before creating UI.
- Follow `docs/28-frontend-stack-optimization-and-customer-experience.md` before adding or replacing frontend libraries.
- Use React Router for public, protected, restricted, and lazy-loaded routes.
- Use Radix UI Primitives only through custom project wrappers.
- Use Lucide icons through `AppIcon.jsx`; do not use emoji icons.
- Use Motion only through shared wrappers such as `AnimatedPage`, `FadeIn`, `AnimatedList`, `Modal`, and `Button`.
- Keep animation presets centralized in `frontend/src/utils/animations.js`.
- Treat Motion as UI orientation only. It must not animate financial truth, slow down data entry, hide errors, or appear in print output.
- Use visual analytics as report aids only. Backend report totals and report tables remain the source of truth.
- Use Recharts for normal dashboard/report charts and reserve Apache ECharts for later advanced BI or large analytical views.
- Use React Hook Form and Zod for forms.
- Use TanStack Table for complex tables and TanStack Virtual for large visible lists.
- Use date-fns for frontend date formatting, parsing, and fiscal date helpers.
- Use Vitest, MSW, Playwright, and axe-core for frontend test coverage.
- Keep external telemetry and external feature-flag services optional so private ERP mode works without them.
- Use shared `DataTable`, `FilterBar`, `PageHeader`, `ConfirmDialog`, `StatusBadge`, and print/export helpers instead of page-local duplicates.
- Every page must include loading, empty, error, success, and permission-denied states when applicable.

## 11. Backend Rules

- Controllers must not contain business calculations.
- Follow `docs/15-business-logic-detailed-rules.md` before implementing workflows.
- Controllers must not run raw SQL.
- Services own workflows such as posting invoices, stock movement, ledger posting, payments, returns, and imports.
- Repositories own reusable queries such as filtered lists, ledger ranges, report data, and product lookup.
- Form Requests own validation and authorization checks where appropriate.
- Resources own output shape and money conversion at API edges when needed.
- Policies own role and permission checks.
- Jobs handle slow work such as exports, imports, email, backup verification, and large report generation.

## 12. Git and Delivery Rules

- Branch names use `feature/`, `fix/`, `chore/`, or `hotfix/`.
- Documentation-only branches may use `docs/`.
- Commit messages use Conventional Commits, for example `feat: add sale invoice posting`.
- Do not commit directly to `main`.
- Pull requests must pass backend tests, frontend tests, linting, build checks, Docker build checks, and configured security checks.
- Protected branches: `main`, `staging`.
- GitHub branch protection, PR templates, issue templates, CODEOWNERS, Dependabot, CodeQL, dependency review, staging/production environments, release tags, deployment approvals, and rollback rules are defined in `docs/29-github-ci-cd-and-repository-governance.md`.
- Never commit secrets, `.env` files, backups, database dumps, private keys, logs, customer exports, `vendor/`, or `node_modules/`.
- Production deployment must use GitHub environments and approval rules where available.
- AI agents must not force push, bypass failed checks, or deploy to production without explicit user approval.

## 13. Required Reading Order

1. `SKILL.md`
2. `ERP_MASTER_PLAN.md`
3. `DIRECTORY_STRUCTURE.md`
4. `docs/01-architecture-and-stack.md`
5. `docs/14-frontend-appearance-and-ux.md` for frontend work
6. `docs/15-business-logic-detailed-rules.md` for business workflows
7. `docs/27-visual-analytics-and-reporting.md` for chart, dashboard visual, report visual, analytics, or Motion work
8. `docs/28-frontend-stack-optimization-and-customer-experience.md` for frontend stack, optimization, accessibility, telemetry, or customer experience work
9. `docs/29-github-ci-cd-and-repository-governance.md` for GitHub, CI/CD, branch, PR, release, or deployment governance work
10. `docs/30-handler-communication-and-task-reporting.md` for status reporting and Handler updates
11. `docs/31-document-production-readiness-audit.md` for full-doc reviews, release readiness, or broad production hardening work
12. `docs/32-document-coherence-and-cross-reference-audit.md` for full-package coherence, cross-reference, and external-reference reviews
13. `docs/24-ai-implementation-prompts.md` when starting a new AI session or implementation task
14. The specific module document or plan section being implemented

## 14. AI Rules Before Writing Code

1. Read this file.
2. Identify the module and layer being changed.
3. Use targeted reading. Do not load or paste entire docs when a section-level read is enough.
4. When creating the initial app skeleton, use official scaffolding commands such as Composer/Laravel and npm/Vite instead of manually writing framework files.
5. Keep the Handler updated in simple non-technical language before starting, during major steps, when blocked, and when finished.
6. Follow the naming conventions.
7. Reuse existing services, resources, form requests, components, hooks, constants, and utilities first.
8. Keep files small and beginner-readable.
9. Use English only.
10. Keep money as integer paisas in storage.
11. Enforce authorization in backend policies.
12. Add or update tests for every behavior change.
13. Check customization, monetization, reliability, and support implications for production-facing features.
14. Check `docs/31-document-production-readiness-audit.md` when a change touches more than one layer or document.
15. Check `docs/32-document-coherence-and-cross-reference-audit.md` when adding, renaming, removing, or broadly changing documentation.
16. Do not introduce enterprise complexity into the core workflow unless it is behind a clear configuration or roadmap.
