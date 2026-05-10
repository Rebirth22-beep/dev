# 01 - Architecture and Stack

This document explains the technical foundation of Al-Ghani ERP.

## 1. Architecture Goals

The system must be:

- Beginner-readable
- DRY and reusable
- Easy to extend
- Safe for accounting and stock workflows
- Practical for a local shop
- Structured enough for enterprise expansion

The most important rule is separation of responsibility. Each layer has one job.

## 2. Layered Flow

Frontend request flow:

```text
Page -> hook -> service -> Axios -> API
```

Backend request flow:

```text
Route -> controller -> Form Request -> Policy -> Service -> Repository/Model -> Resource -> JSON response
```

Background flow:

```text
Controller or Service -> Job -> Queue in Redis -> Worker -> Service -> Audit log
```

Report flow:

```text
Report page -> report hook -> report service -> API -> ReportService -> PostgreSQL query -> Resource -> print/export
```

Visual analytics flow:

```text
Analytics page -> visual hook -> report service -> API -> ReportVisualizationService -> PostgreSQL aggregate query -> chart resource -> chart component
```

## 3. Stack Decisions

| Area | Decision | Reason |
| --- | --- | --- |
| Backend | Laravel 13 | Mature PHP framework with strong routing, validation, policies, queues, resources, and migrations |
| PHP | 8.4 | Modern PHP runtime with strong current compatibility |
| Frontend | React 19 | Component-based UI with a large ecosystem |
| Build tool | Vite 8 | Fast local development and production builds |
| Routing | React Router | Protected routes, nested layouts, lazy route loading, and route errors |
| Styling | Tailwind CSS v4 | Utility-first styling and fast iteration |
| Accessible primitives | Radix UI Primitives | Unstyled accessible behavior while preserving custom ERP design |
| Tables | TanStack Table and TanStack Virtual | Headless table logic and fast large-list rendering |
| Visual analytics | Recharts first, Apache ECharts later | Simple React charts in R1 and advanced BI charts later |
| Database | PostgreSQL 18 | Strong relational database for ledgers, reporting, indexes, constraints, and future enterprise needs |
| Cache/queue | Redis 8 | Fast cache, queue driver, rate-limit backing, and background job support |
| Auth | Laravel Sanctum | Token auth that fits a Laravel REST API |
| Forms | React Hook Form + Zod | Reusable validation and form state |
| API data | React Query | Server state caching, refetching, loading, and error handling |
| Global UI state | Zustand | Small shared state store for auth, settings, and notifications |
| Frontend testing | Vitest, MSW, Playwright, axe-core | Unit, mock API, browser workflow, and accessibility coverage |

## 4. Beginner-Friendly Code Rules

- Use long clear names instead of clever short names.
- Keep pages focused on layout and composition.
- Keep services focused on workflow.
- Keep reusable UI in shared components.
- Keep repeated constants in one place.
- Write short comments only where the next developer would otherwise struggle.
- Use one obvious pattern repeatedly instead of many clever patterns.

## 5. Local Shop and Enterprise Mode

The ERP must support two levels:

| Level | Meaning | R1 production core behavior |
| --- | --- | --- |
| Local shop | One business, one stock location, simple roles | Enabled by default |
| Enterprise ready | More control, approvals, branches, warehouses, BI | Planned through settings and roadmap |

R1 should not force enterprise complexity. It should create extension points:

- `settings` table stores module toggles.
- `config/erp.php` stores default behavior.
- Stock tables include clear relationships that can later connect to warehouses.
- Services are separated so workflows can later add approvals without rewriting pages.

## 6. Frontend Architecture

Core folders:

- `components/ui`: base reusable UI components.
- `components/layout`: shell, navigation, topbar, page headers.
- `components/forms`: reusable form inputs and ERP search controls.
- `components/print`: print layouts for invoices and reports.
- `components/motion`: shared animation wrappers.
- `components/charts`: reusable report and dashboard chart components.
- `components/primitives`: Radix wrappers used by custom UI components.
- `components/table`: TanStack Table and virtualization wrappers.
- `pages`: route-level screens grouped by ERP module.
- `services`: API calls grouped by backend module.
- `hooks`: reusable business and UI hooks.
- `constants`: roles, permissions, routes, API endpoints, statuses.
- `utils`: money, date, exports, validation helpers, animation presets.
- `pages/reports/analytics`: chart-based report aids that link back to table reports.

Rules:

- No direct Axios calls inside pages.
- No inline SVG icons inside pages.
- No page-local copies of shared tables, modals, filters, badges, or money formatting.
- Every page must handle loading, empty, error, and permission states.
- Chart pages must use backend totals and report filters. Charts are visual aids, not a separate source of financial truth.
- Large tables must use backend pagination first and virtualization when visible row counts become large.
- External telemetry and feature flags are optional so private ERP mode can run without third-party services.

## 7. Backend Architecture

Core folders:

- `Controllers/Api/V1`: thin API controllers.
- `Requests`: validation and request authorization.
- `Services`: business workflows.
- `Repositories`: shared queries.
- `Models`: Eloquent models and relationships.
- `Resources`: API response transformers.
- `Policies`: authorization.
- `Observers`: model lifecycle hooks for audit and posting triggers where appropriate.
- `Jobs`: background jobs.
- `Enums`: stable business values.
- `Support`: shared helpers such as API response helpers and money conversion.

Controller rule:

```text
authorize -> validate -> call service -> return resource
```

Service rule:

```text
start transaction -> execute workflow -> write stock/ledger/audit -> return model/result
```

## 8. Database Architecture

PostgreSQL stores:

- Users and roles
- Settings and fiscal years
- Parties
- Products and batches
- Invoices and returns
- Stock movements
- Accounting journals
- Reports source data
- Audit logs
- Attachments metadata

Redis handles:

- Queues
- Cache
- Rate limit support
- Optional session/cache backing where configured

Money rule:

- Database field names use `_paisa` or `_paisas`.
- UI labels show rupees.
- Conversion happens through shared frontend and backend helpers.

## 9. API Architecture

API prefix:

```text
/api/v1
```

Success response:

```json
{
  "success": true,
  "data": {},
  "message": "Action completed.",
  "meta": {}
}
```

Error response:

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {}
}
```

Common query parameters:

- `page`
- `per_page`
- `search`
- `sort`
- `direction`
- `from_date`
- `to_date`
- `status`
- `party_id`
- `product_id`
- `fiscal_year_id`

## 10. Production Architecture

Production runs on a VPS using Docker Compose:

- Nginx receives HTTPS traffic.
- PHP-FPM runs Laravel.
- Queue worker runs Laravel jobs.
- Scheduler runs Laravel scheduled commands.
- PostgreSQL stores data.
- Redis handles queues/cache.
- Frontend builds to static files served by Nginx.
- Backups run on a schedule and are tested with restore checks.

GitHub delivery architecture:

- Pull requests carry reviewed changes.
- GitHub Actions run backend tests, frontend tests, builds, Docker checks, security scans, and deployment workflows.
- GitHub environments protect staging and production secrets.
- Release tags connect code, deployment, smoke checks, and rollback notes.
- Repository governance follows `docs/29-github-ci-cd-and-repository-governance.md`.

## 11. Compatibility Notes

- R1 uses JavaScript JSX for beginner readability.
- TypeScript migration is planned later.
- Multi-warehouse is planned later.
- Branch/company expansion is planned later.
- Tax fields are included in R1 but can be disabled in settings.

## 12. Production Architecture Gates

Architecture is production-ready only when these cross-layer contracts are true:

- Frontend never becomes the source of truth for money, stock, permission, tax, or ledger totals.
- Backend services own business decisions and write audit logs for important changes.
- Database constraints protect critical relationships, money, stock, and posted documents.
- API responses use one envelope, one error style, request IDs, and documented versioning.
- Queues handle long work such as exports, imports, backups, and future notifications.
- GitHub CI checks run before merge and deployment.
- Docker deployment can be rebuilt from source and configuration without manual file copying.
- Backup, restore verification, health checks, readiness checks, and rollback are treated as part of the application, not afterthoughts.
- Handler communication is part of every setup, release, incident, and production-risk task.
