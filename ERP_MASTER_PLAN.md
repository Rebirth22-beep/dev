# Al-Ghani ERP - Maximum Blueprint

This is the master implementation blueprint for Al-Ghani ERP. It connects the project rules, folder plan, backend plan, frontend plan, database plan, API contracts, testing plan, Docker plan, and enterprise roadmap.

The project is intentionally planned so an absolute beginner can follow the structure while an engineer can implement it without guessing.

## 1. Read This First

Read files in this order before implementation:

1. `SKILL.md`
2. `ERP_MASTER_PLAN.md`
3. `DIRECTORY_STRUCTURE.md`
4. `docs/01-architecture-and-stack.md`
5. `docs/21-release-roadmap-r0-to-r7.md`
6. `docs/25-existing-app-lessons-r1-to-r7.md`
7. `docs/26-machine-readiness-and-dependency-bootstrap.md` before setup, dependency install, build, tests, or startup work
8. `docs/27-visual-analytics-and-reporting.md` before dashboard chart, report visual, analytics, chart export, or chart API work
9. `docs/28-frontend-stack-optimization-and-customer-experience.md` before frontend framework, library, routing, table, accessibility, telemetry, feature-flag, or customer-personalization changes
10. `docs/29-github-ci-cd-and-repository-governance.md` before GitHub, branch, PR, CI/CD, release, deployment approval, or repository governance work
11. `docs/30-handler-communication-and-task-reporting.md` before starting implementation, setup, deployment, GitHub, long-running, or status-heavy work
12. `docs/31-document-production-readiness-audit.md` before full-package documentation reviews, production-readiness checks, and release gate reviews
13. `docs/32-document-coherence-and-cross-reference-audit.md` before full-package coherence, cross-reference, and external-reference reviews
14. The specific module or layer document for the task

Current status:

- The repository currently contains planning files only.
- Application code should be created after these plans are accepted.
- The current folder is the repository root: `E:\dev\al-ghani-erp`.
- Do not create an extra wrapper folder.

## 2. Product Goal

Al-Ghani ERP is a trading and agricultural ERP for managing:

- Sales invoices
- Purchase entries
- Sales returns
- Purchase returns
- Customers
- Suppliers
- Party ledgers
- Worker khata
- Partners
- Products
- Batches
- Stock alerts
- Stock adjustments
- General ledger
- Trial balance
- Profit and loss
- Balance sheet
- Cash flow
- Reports
- Settings
- Users, roles, permissions, audit logs, exports, imports, backups, and future enterprise extensions
- Custom branding, themes, density modes, configurable modules, custom fields, saved reports, support workflows, and monetization/licensing when product mode is enabled

The ERP must work for a local shop first and scale toward enterprise use later.

## 3. Standard Stack

| Layer | Choice |
| --- | --- |
| Backend | Laravel 13, PHP 8.4 |
| API | REST, `/api/v1`, JSON envelopes |
| Auth | Laravel Sanctum |
| Database | PostgreSQL 18 |
| Cache and queues | Redis 8 |
| Frontend | React 19, Vite 8, JavaScript JSX |
| Routing | React Router |
| Styling | Tailwind CSS v4 |
| Accessible primitives | Radix UI Primitives wrapped by custom components |
| Forms | React Hook Form and Zod |
| Data fetching | TanStack React Query |
| Tables and virtualization | TanStack Table and TanStack Virtual |
| Global state | Zustand |
| HTTP | Axios |
| Dates | date-fns |
| Icons | Lucide through `AppIcon.jsx` |
| Animations | Motion through shared wrappers |
| Visual analytics | Recharts for standard charts; Apache ECharts later for advanced BI |
| Frontend testing | Vitest, MSW, Playwright, axe-core |
| Optional observability | Sentry or private equivalent through `errorReporter` |
| Dev and production | Docker Compose |
| Production hosting | VPS with Nginx and HTTPS |

Official references:

- Laravel: https://laravel.com/docs/13.x/releases
- React: https://react.dev/blog/2025/10/01/react-19-2
- Vite: https://vite.dev/guide/
- Tailwind CSS: https://tailwindcss.com/blog/tailwindcss-v4
- Motion: https://motion.dev/docs/react
- React Router: https://reactrouter.com/home
- Radix UI: https://www.radix-ui.com/primitives/docs/overview/introduction
- TanStack Query: https://tanstack.com/query/latest/docs/framework/react/overview
- TanStack Table: https://tanstack.com/table/latest
- TanStack Virtual: https://tanstack.com/virtual/latest/docs/framework/react
- Recharts: https://recharts.github.io/en-US/
- Apache ECharts: https://echarts.apache.org/en/index.html
- Vitest: https://vitest.dev/
- Playwright: https://playwright.dev/docs/intro
- PostgreSQL: https://www.postgresql.org/about/news/postgresql-18-released-3142/
- Redis: https://redis.io/docs/latest/develop/whats-new/8-0/

## 4. Architecture Summary

Frontend:

- Pages are organized by ERP module.
- Pages call hooks.
- Hooks call services.
- Services call the backend API through one Axios instance.
- Shared UI belongs in `frontend/src/components`.
- Shared logic belongs in hooks, utils, constants, and services.
- Daily ERP screens are workflow-first, dense, keyboard-friendly, and optimized for repeated shop use.
- Reports are a first-class frontend module with catalog, filters, summary cards, tables, print, PDF, CSV or Excel export, and job status where needed.
- Visual analytics are report aids. They use the same backend filters and totals as the report table.
- Frontend optimization uses route-level lazy loading, headless tables, virtualization, optional telemetry, and customer-owned preferences.
- GitHub is the controlled delivery system. Branch protection, pull requests, required checks, security scans, environments, release tags, and rollback rules are part of production readiness.

Backend:

- Routes point to controllers.
- Controllers authorize, validate, call services, and return resources.
- Services contain business workflow logic.
- Repositories contain reusable query logic.
- Form Requests contain validation.
- Resources contain API output shape.
- Policies contain permissions.
- Jobs handle slow background work.
- Posting, stock, ledger, report, backup, restore, sequence, and audit behavior stays in backend services.

Database:

- PostgreSQL stores all business data.
- Redis handles cache, queues, sessions where configured, and rate-limit support.
- Money is stored as integer paisas.
- Critical records use soft deletes.
- Important actions write audit logs.
- Ledger posting uses double-entry accounting.

Product layer:

- Appearance is controlled by design tokens and settings.
- Business rules are documented separately from technical structure.
- Customization uses module toggles, metadata, print templates, saved reports, and permissions.
- Monetization and licensing are optional product layers, not hardcoded into private ERP mode.
- Reliability, incident response, support, and customer success are treated as production features.
- One-click local startup, first-run setup, health checks, readiness reports, backup checks, and restore proof are treated as product features.
- Handler communication is part of the delivery process. The Handler must receive simple non-technical start, progress, blocker, and completion updates.

## 5. Module Map

| Module | Frontend page group | Backend owner | Main purpose |
| --- | --- | --- | --- |
| Auth | `pages/auth` | `AuthController`, `AuthService` | Login, logout, current user |
| Dashboard | `pages/dashboard` | `DashboardController` | KPIs, charts, alerts, recent bills |
| Sales invoices | `pages/trading/sales-invoices` | `SaleInvoiceController`, `SaleInvoiceService` | Create, edit, post, print, cancel sales |
| Purchase entry | `pages/trading/purchase-entry` | `PurchaseEntryController`, `PurchaseEntryService` | Receive stock and supplier bills |
| Sales returns | `pages/trading/sales-returns` | `SalesReturnController`, `SalesReturnService` | Reverse sales and restock items |
| Purchase returns | `pages/trading/purchase-returns` | `PurchaseReturnController`, `PurchaseReturnService` | Return goods to supplier |
| Customers | `pages/parties/customers` | `CustomerController` | Customer master and ledger |
| Suppliers | `pages/parties/suppliers` | `SupplierController` | Supplier master and ledger |
| Party ledger | `pages/parties/party-ledger` | `PartyLedgerController`, `PartyLedgerService` | Receivable and payable ledger |
| Payments | `pages/payments` | `PaymentController`, `PaymentService` | Customer receipts, supplier payments, allocations, overpayments |
| Worker khata | `pages/parties/worker-khata` | `WorkerController`, `WorkerKhataService` | Daily wage and monthly salary tracking |
| Partners | `pages/parties/partners` | `PartnerController` | Partner accounts and ledgers |
| Products | `pages/stock/product-register` | `ProductController` | Product master data |
| Batches | `pages/stock/batch-tracking` | `BatchController` | Batch-level stock visibility |
| Stock alerts | `pages/stock/stock-alerts` | `StockAlertController`, `StockAlertService` | Low stock warnings |
| Stock adjustments | `pages/stock/stock-adjustments` | `StockAdjustmentController`, `StockLedgerService` | Manual correction with reason |
| Accounts | `pages/accounts` | Account controllers, `JournalService` | GL, trial balance, P&L, balance sheet, cash flow |
| Reports | `pages/reports` | `ReportController`, `ReportService` | Printable and exportable reports |
| Visual analytics | `pages/reports/analytics` | `AnalyticsController`, `ReportVisualizationService` | KPI cards, charts, drilldowns, analytical report aids |
| Messaging | invoice/report actions | `WhatsAppMessageController`, `WhatsAppMessageService` | Generate customer-safe WhatsApp text without changing business records |
| Lookups | shared form controls | `LookupController`, lookup services | Fast party/product search, unique autofill, and picker fallback |
| Settings | `pages/settings` | `SettingController`, `UserController` | Users, roles, company, fiscal year, tax, modules |

## 6. Implementation Phases

1. Foundation
   - Run machine readiness checks before downloads, installs, builds, tests, migrations, or startup.
   - Create Laravel and Vite apps with official scaffolding commands, not manually written framework skeleton files.
   - Preferred scaffold commands: `composer create-project laravel/laravel backend "^13.0"` and `npm create vite@latest frontend -- --template react`.
   - Configure Docker, PostgreSQL, Redis, Nginx, env files, linting, tests, and CI.
   - Add shared API envelopes, error handling, auth scaffolding, layout, icons, and UI primitives.

2. Identity and settings
   - Implement users, roles, permissions, company settings, fiscal years, tax settings, module toggles, and audit logs.

3. Parties and products
   - Implement customers, suppliers, partners, workers, products, batches, lookup modals, and reusable tables.

4. Trading and stock
   - Implement sales invoices, purchases, returns, stock movements, stock alerts, adjustments, posting, cancellation, and print layouts.

5. Accounting
   - Implement chart of accounts, journal entries, party ledgers, general ledger, trial balance, P&L, balance sheet, and cash flow.

6. Reports and exports
   - Implement report filters, visual aids, analytics cards, chart views, print views, PDF export, Excel export, import templates, and background jobs.

7. Production readiness
   - Add backups, restore instructions, local one-click startup, first-run setup, health checks, readiness reports, GitHub branch protection, CI/CD checks, security scans, monitoring notes, seed data, deployment scripts, and final acceptance tests.

8. Enterprise roadmap
   - Add planned approvals, attachments, barcode labels, multi-branch, multi-warehouse, advanced BI, and advanced workflow controls.

9. Product maturity
   - Add appearance customization, custom fields, report builder, licensing, support workflows, reliability dashboards, incident runbooks, and compliance readiness evidence.

## 7. Acceptance Rules

Every implemented feature must satisfy these rules:

- A frontend page has a route, service call, hook, loading state, empty state, error state, permission behavior, and test scenario.
- A backend module has routes, controller, request validation, service logic, resource output, policy authorization, and tests.
- Initial Laravel and Vite app skeletons are created by official tooling instead of manually written by AI.
- AI agents minimize token usage by reading targeted sections, using search, and summarizing instead of pasting large files.
- GitHub pull requests, required checks, branch protection, and deployment approvals are configured before production deployment.
- The Handler receives clear plain-language updates when tasks start, during major steps, when blocked, and when completed.
- The production audit in `docs/31-document-production-readiness-audit.md` is checked for broad changes and release readiness.
- All money is stored as integer paisas.
- Tax behavior is configurable.
- Important create, update, delete, post, cancel, import, and export actions create audit logs.
- PostgreSQL and Redis are used consistently in Docker, env, backend config, and docs.
- Docs and UI remain English-only.

## 8. What Not To Do In R1 Production Core

- Do not force multi-warehouse or branch tracking into every stock table.
- Do not create page-local API calls.
- Do not put business logic inside React pages or Laravel controllers.
- Do not duplicate form, table, modal, filter, print, export, or money formatting logic.
- Do not store rupee-formatted strings in money fields.
- Do not rely on frontend permissions for security.

## 9. Split Documentation Index

| File | Purpose |
| --- | --- |
| `docs/01-architecture-and-stack.md` | Technical architecture and stack decisions |
| `docs/02-backend-blueprint.md` | Backend structure, module files, services, resources, tests |
| `docs/03-frontend-blueprint.md` | Frontend structure, pages, UI system, state, hooks |
| `docs/04-database-schema-postgresql.md` | PostgreSQL schema plan, money, tax, indexes, relationships |
| `docs/05-api-contracts.md` | API envelopes, routes, filters, errors, endpoint map |
| `docs/06-page-and-route-plan.md` | Page-by-page route and UI behavior plan |
| `docs/07-module-workflows.md` | Business workflows and posting rules |
| `docs/08-permissions-and-security.md` | Roles, permissions, auth, policy and security rules |
| `docs/09-testing-and-qa.md` | Test plan, scenarios, acceptance checks |
| `docs/10-docker-vps-deployment.md` | Docker, VPS, backups, deployment and operations |
| `docs/11-implementation-order.md` | Ordered implementation checklist |
| `docs/12-enterprise-roadmap.md` | Enterprise features and upgrade phases |
| `docs/13-beginner-glossary.md` | Beginner explanations for ERP and technical terms |
| `docs/14-frontend-appearance-and-ux.md` | Professional ERP appearance, layout, themes, density, accessibility |
| `docs/15-business-logic-detailed-rules.md` | Detailed sales, purchase, stock, ledger, tax, return, fiscal-year rules |
| `docs/16-customization-and-configuration.md` | Module toggles, custom fields, print templates, workflow settings |
| `docs/17-monetization-and-licensing.md` | Plans, license modes, subscriptions, trials, plan enforcement |
| `docs/18-corporate-trust-security-and-compliance.md` | NIST, OWASP, CIS, privacy, SOC 2 readiness planning |
| `docs/19-reliability-sre-and-incident-response.md` | SLOs, monitoring, alerts, incidents, runbooks, recovery |
| `docs/20-support-onboarding-and-customer-success.md` | Onboarding, help, support tickets, release notes, data export promise |
| `docs/21-release-roadmap-r0-to-r7.md` | Complete staged roadmap from blueprint to global advanced ERP |
| `docs/22-design-system-and-theme-tokens.md` | Theme tokens, density tokens, component inventory |
| `docs/23-report-builder-and-custom-fields.md` | Saved reports, report builder phases, custom field metadata |
| `docs/24-ai-implementation-prompts.md` | Copy-paste prompts for AI planning, implementation, review, testing, and deployment |
| `docs/25-existing-app-lessons-r1-to-r7.md` | Practical lessons from the existing app mapped into R1-R7 requirements |
| `docs/26-machine-readiness-and-dependency-bootstrap.md` | Machine checks, dependency bootstrap, missing-download rules, readiness report format |
| `docs/27-visual-analytics-and-reporting.md` | Motion explanation, chart stack, visual report plan, analytics APIs, and chart acceptance rules |
| `docs/28-frontend-stack-optimization-and-customer-experience.md` | Frontend library decision matrix, alternatives, performance rules, telemetry privacy, and customer personalization |
| `docs/29-github-ci-cd-and-repository-governance.md` | GitHub branch protection, PR rules, CI/CD, security scans, environments, releases, and rollback governance |
| `docs/30-handler-communication-and-task-reporting.md` | Handler status updates, non-technical explanations, blocker reporting, completion summaries |
| `docs/31-document-production-readiness-audit.md` | One-by-one production-readiness audit for root docs and every split planning document |
| `docs/32-document-coherence-and-cross-reference-audit.md` | Internal, external, and cross-reference audit report for the complete documentation package |
