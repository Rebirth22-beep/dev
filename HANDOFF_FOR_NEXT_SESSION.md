# Al-Ghani ERP - Session Handoff

**Date created:** 2026-05-09 / 2026-05-10
**Session goal completed:** moved from R0 (planning) toward R1 (production core); started writing real code.
**Read this first** in any new Claude session, alongside `SKILL.md`, `ERP_MASTER_PLAN.md`, `DIRECTORY_STRUCTURE.md`, and the docs listed in `SKILL.md` section 13.

---

## 1. Project identity

- Product: Al-Ghani ERP - trading, agricultural, inventory, accounting, operations.
- **Project root: `E:\dev\al-ghani-erp`** (moved from `C:\Users\SMART\OneDrive\Documents\New project 2` then briefly `C:\dev\al-ghani-erp`; final location is on E: drive as of 2026-05-10).
- Sandbox mount alias from earlier sessions referenced `New project 2`; ignore that alias and use the absolute Windows path `E:\dev\al-ghani-erp`.
- Stack: Laravel 13 + PHP 8.4 + PostgreSQL 18 + Redis 8 backend, React 19 + Vite 8 + Tailwind CSS v4 frontend, Docker Compose for local PostgreSQL and Redis.
- Status: R0 documentation complete and audited (`docs/31`, `docs/32` both pass). R1 implementation in progress.

---

## 2. Required reading order for the next session

The 16-file mandatory list lives in `SKILL.md` section 13. Minimum:

1. `SKILL.md`
2. `ERP_MASTER_PLAN.md`
3. `DIRECTORY_STRUCTURE.md`
4. `docs/01-architecture-and-stack.md`
5. `docs/14-frontend-appearance-and-ux.md`
6. `docs/15-business-logic-detailed-rules.md`
7. `docs/16-customization-and-configuration.md`
8. `docs/21-release-roadmap-r0-to-r7.md`
9. `docs/25-existing-app-lessons-r1-to-r7.md`
10. `docs/26-machine-readiness-and-dependency-bootstrap.md`
11. `docs/27-visual-analytics-and-reporting.md`
12. `docs/28-frontend-stack-optimization-and-customer-experience.md`
13. `docs/29-github-ci-cd-and-repository-governance.md`
14. `docs/30-handler-communication-and-task-reporting.md`
15. `docs/31-document-production-readiness-audit.md`
16. `docs/32-document-coherence-and-cross-reference-audit.md`
17. **This file (`HANDOFF_FOR_NEXT_SESSION.md`).**

Also relevant for the recap merge work: `AlGhani_ERP_Complete_Recap.md` (legacy/source recap, business requirements only).

---

## 3. Decisions made this session

1. **Project moved out of OneDrive.** OneDrive was choking on `vendor/` sync; bash commands timed out. Moved to `C:\dev\al-ghani-erp` and then to `E:\dev\al-ghani-erp` (current). Project must stay outside any synced folder permanently.
2. **Backend scaffold runs on the user's Windows host, not in the sandbox.** The sandbox proxy blocks `packagist.org` and `getcomposer.org`, and the sandbox has no sudo to install PHP 8.4 or Composer. User runs `composer create-project laravel/laravel backend "^13.0"` themselves.
3. **Frontend scaffold ran in the sandbox.** npm registry is reachable, Node v22 + npm 10 are present in the sandbox.
4. **`node_modules/` and `vendor/` never live in cloud-synced folders.** Never. Anywhere.
5. **`npm install` runs on the Windows host.** Full dependency tree is declared in `frontend/package.json`; user installs locally so node_modules stays on disk.
6. **Tailwind v4 setup** uses `@tailwindcss/vite` plugin + a CSS `@theme` block in `globals.css`. No `tailwind.config.js`.
7. **Frontend path aliases** in `vite.config.js`: `@`, `@components`, `@pages`, `@services`, `@hooks`, `@stores`, `@utils`, `@constants`, `@config`.
8. **Recap merge across 7 docs is paused after 1.5 docs.** See section 5.

---

## 4. Task state at handoff

| # | Task | Status | Notes |
|---|---|---|---|
| 1 | Run machine readiness check | completed | PHP/Composer/Docker missing in sandbox; Node/npm/git present; Packagist/getcomposer blocked by allowlist. |
| 2 | Scaffold Laravel 13 backend | completed | `backend/artisan`, `backend/composer.json`, `.env`, and Laravel framework folders exist under `E:\dev\al-ghani-erp\backend`. `routes/api.php` is still pending because Laravel 13 creates it when API wiring is added. |
| 3 | Scaffold React 19 + Vite 8 frontend | completed | Done in sandbox. Project structure layered. |
| 4 | Set up Docker Compose for PostgreSQL 18 and Redis 8 | completed | `docker-compose.yml`, `docker/postgres/init.sql`, `docker/redis/redis.conf` present. |
| 5 | Initial repository hygiene | completed | Root `.gitignore`, `.env.example`, `README.md`, full `.github/` set. |
| 6 | Layer Al-Ghani structure into Laravel | in_progress | Foundation files added 2026-05-10: config/erp.php, app/Support (5), app/Enums (9), app/Exceptions (4), app/Http/Middleware (2), 32 migrations covering all docs/04 tables. Pending: Sanctum install (`php artisan install:api`), routes/api.php content, models, services, controllers, seeders. |

---

## 5. Recap merge status

Goal: merge `AlGhani_ERP_Complete_Recap.md` business rules into the current Laravel/React/PostgreSQL plan without copying the old architecture.

### Done In Docs

- `docs/15-business-logic-detailed-rules.md` contains the detailed source rules for packaging, pricing/profit, payments, WhatsApp messaging, Access import, sales invoice details, and purchase receiving.
- `docs/07-module-workflows.md` now covers sales, purchases, payment allocation, WhatsApp generation behavior inside sales, and party-ledger effects.
- `docs/06-page-and-route-plan.md` now covers sales invoice enrichment, purchase receiving enrichment, payments pages, allocation states, WhatsApp states, and carton/unit entry.
- `docs/02-backend-blueprint.md` now covers `PaymentService`, `ProductLookupService`, `WhatsAppMessageService`, lookup services, and related policies/validation.
- `docs/04-database-schema-postgresql.md` now covers carton/unit snapshots, supplier invoice references, supplier batch tracking, expected sale rate, payment allocation, price history, and WhatsApp message logs.
- `docs/05-api-contracts.md` now covers sale WhatsApp generation, purchase reference rules, payments endpoints, allocation rules, and new business errors.
- `docs/08-permissions-and-security.md` and `docs/09-testing-and-qa.md` now include payment, WhatsApp, batch override, and allocation coverage.
- `DIRECTORY_STRUCTURE.md` and `ERP_MASTER_PLAN.md` now include planned payments, messaging, lookup, price-history, and WhatsApp log files.

### Remaining Doc Detail To Improve Later

- Add a dedicated Access import API/job/schema section when import implementation is started.
- Expand `docs/27-visual-analytics-and-reporting.md` with a legacy report-name mapping table.
- Expand settings docs for WhatsApp templates, printing defaults, pricing method, and stock picking mode before settings implementation.

Backend implementation order is now: API route file and Sanctum wiring first, then models/seeders, then services/controllers/resources/policies/tests to match docs `02`, `04`, `05`, `06`, `07`, `08`, `09`, and `15`.

---

## 6. Files changed and created this session

### Doc edits
- `docs/15-business-logic-detailed-rules.md` (4 inline expansions + 7 new sections)
- `docs/07-module-workflows.md` (2 inline expansions; new workflow sections still pending)

### Frontend (`frontend/`)
- `package.json` - full dependency tree (React 19, Vite 8, Tailwind v4, TanStack Query/Table/Virtual, Zustand, axios, react-hook-form, zod, date-fns, lucide-react, motion, recharts, Radix primitives; dev: vitest, MSW, Playwright, axe-core, prettier).
- `vite.config.js` - React + Tailwind plugins + path aliases + Vitest config.
- `index.html` - Al-Ghani title, meta, color-scheme.
- `.env.example`, `README.md`.
- `src/styles/globals.css` - Tailwind v4 import + `@theme` tokens (colors, spacing, density, motion, fonts, dark theme override, reduced-motion, focus-visible).
- `src/styles/print.css` - print rules.
- `src/constants/{routes,apiEndpoints,roles,permissions,invoiceStatus,paymentTypes,seasons}.js`.
- `src/utils/{money,formatCurrency,formatDate,animations}.js`.
- `src/config/{axios,queryClient}.js`.
- `src/stores/authStore.js`.
- `src/services/authService.js`.
- `src/hooks/{useAuth,usePermission}.js`.
- `src/router/{router,routes,lazyRoutes,routeGuards}.jsx`.
- `src/components/ui/{AppIcon,Button,Spinner}.jsx`.
- `src/components/layout/{AppShell,Sidebar,Topbar}.jsx`.
- `src/pages/auth/{LoginPage,ForgotPasswordPage}.jsx`.
- `src/pages/dashboard/DashboardPage.jsx`.
- `src/pages/trading/{SalesInvoicePage,PurchaseEntryPage}.jsx`.
- `src/pages/parties/{CustomersPage,SuppliersPage}.jsx`.
- `src/pages/stock/ProductsPage.jsx`.
- `src/pages/reports/ReportsPage.jsx`.
- `src/pages/settings/SettingsPage.jsx`.
- `src/pages/NotFoundPage.jsx`.
- `src/test/setup.js`.
- `src/main.jsx` - replaced Vite default starter.
- `src/App.jsx` - replaced Vite default starter.

### Repository hygiene (root)
- `.gitignore` - excludes `.env`, `vendor/`, `node_modules/`, build outputs, logs, backups, dumps, certs, OS noise.
- `.env.example` - Compose defaults.
- `README.md` - project overview, setup, rules.
- `docker-compose.yml` - postgres:18-alpine + redis:8-alpine + healthchecks + volumes.
- `docker/postgres/init.sql` - extensions + timezone.
- `docker/redis/redis.conf` - AOF persistence.

### GitHub governance (`.github/`)
- `PULL_REQUEST_TEMPLATE.md`
- `CODEOWNERS` (placeholder usernames)
- `dependabot.yml` (composer, npm, github-actions, docker; grouped updates)
- `ISSUE_TEMPLATE/{bug_report,feature_request,security_review,production_readiness}.yml`
- `workflows/{backend-tests,frontend-tests,codeql,dependency-review}.yml`

### Backend (`backend/`)
- Initial scaffold was BROKEN in the old synced location (only `vendor/` populated, no `composer.json`/`artisan`/app files). The current backend scaffold at `E:\dev\al-ghani-erp\backend` exists. Remaining work is API/module layering, not framework scaffolding.

---

## 7. Unresolved issues

1. **Verify Laravel re-scaffold integrity** - first action in the next session.
2. **Recap merge incomplete** - 6 docs remaining (07 finish + 06, 02, 04, 05, 27). See section 5 for what each needs.
3. **Vite default starter leftovers** still on disk: `frontend/src/App.css`, `frontend/src/index.css`, `frontend/src/assets/{hero.png,react.svg,vite.svg}`, `frontend/public/icons.svg`, `frontend/public/vite.svg`. Not imported anywhere - dead code, harmless. Cowork blocks `rm` in sandbox; next session can use `mcp__cowork__allow_cowork_file_delete` if cleanup is wanted.
4. **`CODEOWNERS` placeholder usernames** (`@project-admin`, `@backend-owner`, etc.) must be replaced when the GitHub repo exists with real GitHub users.
5. **No git commits yet this session.** User can commit at their preferred granularity. Suggested groupings:
   - `feat(docs): merge Al-Ghani recap business rules into docs/15 and docs/07 (partial)`
   - `chore(repo): root .gitignore, .env.example, README, docker-compose`
   - `feat(frontend): scaffold React 19 + Vite 8 + Tailwind v4 with project structure`
   - `chore(github): governance templates, CI workflows, Dependabot`
6. **Frontend `npm install` not run yet.** User runs it on their Windows host before `npm run dev` works.

---

## 8. Next-session work plan

### Step A - verify Laravel scaffold
Already done on 2026-05-10 from `E:\dev\al-ghani-erp\backend`. All required files present except `routes/api.php` (Laravel 13 ships without it; created when the API is wired).

### Step B - layer project structure into Laravel (task #6)

**Done in 2026-05-10 session (foundation pass):**

1. `backend/.env` and `backend/.env.example` - PostgreSQL/Redis/Sanctum/CORS values matching docker-compose.yml.
2. `backend/config/erp.php` - module toggles, money rule, fiscal-year defaults, Al-Ghani tax mode, default print size A4, profit method FIFO, stock picking mode FIFO_AUTO.
3. `backend/app/Support/` - `ApiResponse.php`, `Money.php`, `DateRange.php`, `ReportFilters.php`, `ReadinessCheck.php`.
4. `backend/app/Enums/` - `InvoiceStatus`, `MovementType`, `PaymentType`, `ProfitMethod`, `PrintSize`, `Season`, `PartyType`, `AccountType`, `PayType` (9 files).
5. `backend/app/Exceptions/` - `BusinessException`, `InsufficientStockException`, `JournalNotBalancedException`, `FiscalYearClosedException`.
6. `backend/app/Http/Middleware/` - `ForceJsonResponse`, `RoleMiddleware`.
7. **Initial migrations** from `docs/04` order (32 files, timestamps `2026_01_01_000001`..`000032`): roles, permissions, role_permission, users-extension, settings, fiscal_years, chart_of_accounts, parties, customers, suppliers, partners, workers, worker_attendances, worker_salaries, products, product_batches, sale_invoices, sale_invoice_lines, purchase_entries, purchase_entry_lines, sales_returns, sales_return_lines, purchase_returns, purchase_return_lines, stock_movements, stock_adjustments, stock_alerts, journal_entries, journal_entry_lines, tax_rates, audit_logs, attachments. Default Laravel `0001_01_01_*` migrations for users/cache/jobs are kept; users is extended via the `add_al_ghani_fields_to_users_table` migration.

**Commands the user runs on the Windows host (in this exact order):**

```powershell
cd E:\dev\al-ghani-erp

# 1. Bring up PostgreSQL 18 + Redis 8 (run once; they auto-restart later).
docker compose up -d

# 2. From the backend folder, install Sanctum and wire routes/api.php + bootstrap/app.php (official command).
cd backend
php artisan install:api

# 3. Run the database migrations against the docker postgres.
php artisan migrate

# 4. (Optional smoke check) Confirm the framework boots clean.
php artisan about

# 5. Frontend dependencies (one-time on this machine).
cd ..\frontend
npm install

# 6. Start the dev servers (two terminals or use composer dev script).
cd ..\backend
php artisan serve   # http://localhost:8000
# In another terminal:
cd ..\frontend
npm run dev         # http://localhost:5173
```

After `php artisan install:api` runs, it creates a fresh `routes/api.php` with `Route::get('/user', ...)`. Replace the contents in the next session with the `/api/v1` route map mirroring `frontend/src/constants/apiEndpoints.js`.

**Pending (next session, in order):**
8. Replace `routes/api.php` with the `/api/v1` group + auth/me/logout + module placeholders.
9. Add `HasApiTokens` trait + role/active scopes to `app/Models/User.php` (Sanctum `install:api` adds the trait already; verify, then add the role relationship).
10. Models: `Role`, `Permission`, `Setting`, `FiscalYear`, `Party`, `Customer`, `Supplier`, `Partner`, `Worker`, `Product`, `ProductBatch`, `StockMovement`, `JournalEntry`, `JournalEntryLine`, `AuditLog` (15 small Eloquent classes).
11. `app/Http/Controllers/Api/V1/AuthController.php` + `app/Http/Requests/Auth/LoginRequest.php` + `app/Http/Resources/UserResource.php` + `app/Services/Auth/AuthService.php`.
12. Service skeletons: `Sales/SaleInvoiceService`, `Purchases/PurchaseEntryService`, `Stock/StockLedgerService`, `Accounting/JournalService`, `Accounting/DocumentSequenceService`, `Accounting/PartyLedgerService`.
13. Seeders: `RoleSeeder`, `PermissionSeeder`, `AdminUserSeeder`, `ChartOfAccountSeeder`, `FiscalYearSeeder`, `SettingSeeder`, `TaxRateSeeder`.
14. Add remaining planned migrations/models from updated `docs/04` where they are not yet present in code: payment allocation, party-product price history, WhatsApp logs, and any purchase/sales line snapshot columns not already implemented.

### Step C - remaining docs polish
Focus on `docs/16`, `docs/23`, and `docs/27` only when implementing settings, custom reports, visual analytics, or Access-import/report-name mapping.

### Step D - cleanups
- `mcp__cowork__allow_cowork_file_delete` for Vite default starter leftovers if desired.
- Replace `CODEOWNERS` placeholders once GitHub repo exists.
- Run `npm install` on Windows host (user action).
- First git commits.

---

## 9. Important paths and commands

### On Windows host
- Project root: `E:\dev\al-ghani-erp`
- Frontend dev: `cd E:\dev\al-ghani-erp\frontend; npm install; npm run dev` -> http://localhost:5173
- Backend dev: `cd E:\dev\al-ghani-erp\backend; php artisan serve` -> http://localhost:8000
- Data services up: `cd E:\dev\al-ghani-erp; docker compose up -d`
- Data services down: `docker compose down`

### In Cowork sandbox
- Old sandbox mount aliases may still show `New project 2`; ignore them. The active Windows project root is `E:\dev\al-ghani-erp`.
- Sandbox tools: PHP **missing**, Composer **missing**, Docker **missing**, Node v22 present, npm 10 present, git 2.34 present, ripgrep 13 present.
- Network: `registry.npmjs.org` reachable; `packagist.org` and `getcomposer.org` blocked by proxy allowlist. Composer commands must run on Windows host.

### Project rules (terse)
- Money stored as integer paisas. Rupees only at UI/print/export edges.
- Backend services own business logic. Controllers stay thin.
- Frontend services own HTTP calls. Pages compose components.
- All Lucide icons through `<AppIcon name="..." />`.
- All routes from `src/constants/routes.js`. All endpoints from `src/constants/apiEndpoints.js`.
- `node_modules/`, `vendor/`, `.env`, dumps, backups never committed.
- Handler updates in plain language: before start, during major steps, when blocked, when finished.
- Reading order before any code: `SKILL.md` -> `ERP_MASTER_PLAN.md` -> `DIRECTORY_STRUCTURE.md` -> `docs/01` -> the rest of the 16-list -> the module-specific doc.
- Use official scaffolding (composer create-project, npm create vite). Never hand-write framework skeleton files.

---

## 10. Suggested opening prompt for the next Claude session

> You are working on Al-Ghani ERP at `E:\dev\al-ghani-erp`. Read `SKILL.md`, `ERP_MASTER_PLAN.md`, `DIRECTORY_STRUCTURE.md`, `HANDOFF_FOR_NEXT_SESSION.md`, and the docs listed in `SKILL.md` section 13. Then resume task #6: layer Al-Ghani project structure into Laravel - `config/erp.php`, `app/Support/`, `app/Enums/`, `app/Http/Controllers/Api/V1/`, `app/Services/`, Sanctum, `routes/api.php`, seeders, policies, resources, and service-backed modules from `docs/02`, `docs/04`, and `docs/05`. Keep the Handler updated in plain non-technical language at start, during, blocked, and finished, per `docs/30`.
