# 24 - AI Implementation Prompts

This document contains copy-paste prompts for AI agents that will plan, build, review, or test Al-Ghani ERP.

Use these prompts to force the AI to read the correct documents, follow the project rules, and avoid inventing structure.

## 1. Master AI Prompt

Use this when starting a new AI session for Al-Ghani ERP.

```text
You are working on Al-Ghani ERP in this repository:
E:\dev\al-ghani-erp

Before doing anything, read these files in order:
1. SKILL.md
2. ERP_MASTER_PLAN.md
3. DIRECTORY_STRUCTURE.md
4. docs/01-architecture-and-stack.md
5. docs/14-frontend-appearance-and-ux.md
6. docs/15-business-logic-detailed-rules.md
7. docs/16-customization-and-configuration.md
8. docs/21-release-roadmap-r0-to-r7.md
9. docs/25-existing-app-lessons-r1-to-r7.md
10. docs/26-machine-readiness-and-dependency-bootstrap.md
11. docs/27-visual-analytics-and-reporting.md
12. docs/28-frontend-stack-optimization-and-customer-experience.md
13. docs/29-github-ci-cd-and-repository-governance.md
14. docs/30-handler-communication-and-task-reporting.md
15. docs/31-document-production-readiness-audit.md
16. docs/32-document-coherence-and-cross-reference-audit.md

Rules:
- Do not create an extra al-ghani-erp folder.
- Keep code beginner-readable, centralized, reusable, maintainable, scalable, and DRY.
- Keep the Handler updated in simple non-technical language before starting, during major steps, when blocked, and when finished.
- Minimize token usage: read targeted sections, use search first, do not paste full docs or large generated files back into chat, and summarize outcomes.
- Use Laravel 13, PHP 8.4, PostgreSQL 18, Redis 8, React 19, Vite 8, Tailwind CSS v4, JavaScript JSX first.
- When starting the actual app skeleton, use official scaffolding commands. Use Composer or the official Laravel installer for Laravel, and npm/Vite scaffolding for React/Vite.
- Do not manually write the initial Laravel framework skeleton, Vite skeleton, vendor folder, or node_modules folder.
- Store all money as integer paisas.
- Put backend business logic in Services, not Controllers.
- Put frontend API calls in services, not pages.
- Use custom reusable UI components and design tokens.
- Follow the R0-R7 roadmap.
- Preserve the workflow, backend, reports, and one-click lessons from docs/25 without copying old flat structure.
- Before installing dependencies, building, testing, or starting services, follow docs/26.
- For charts, report visuals, analytics pages, or Motion usage, follow docs/27.
- For frontend libraries, routing, tables, accessibility primitives, performance, telemetry, feature flags, or customer personalization, follow docs/28.
- For GitHub, branches, commits, pull requests, CI/CD, release tags, deployment approvals, and repository governance, follow docs/29.
- For Handler updates, progress reports, blockers, and completion summaries, follow docs/30.
- For full-doc reviews, release readiness, or production hardening, follow docs/31.
- For coherence, cross-reference, external-link, or full-package audit work, follow docs/32.
- If a task affects appearance, business rules, permissions, customization, monetization, reliability, support, or deployment, read the matching docs first.

Task:
[PASTE TASK HERE]
```

## 2. Planning Prompt Before Coding

Use this before asking AI to implement a large feature.

```text
Read the Al-Ghani ERP documentation package first.

Then create a decision-complete implementation plan for:
[FEATURE OR MODULE NAME]

Your plan must include:
- Goal
- User roles affected
- Frontend pages/components/hooks/services
- Backend controllers/requests/services/repositories/resources/policies
- Database tables/columns/indexes
- API endpoints
- Business rules
- Permissions
- Audit logs
- Loading/empty/error/success UI states
- Tests
- Deployment or migration concerns
- Risks and assumptions

Do not write code yet. Plan only.
```

## 2A. Repository Scaffolding Prompt

Use this only when creating the first real Laravel and React app skeletons.

```text
Scaffold the Al-Ghani ERP application skeleton.

Before running commands, read:
- SKILL.md
- ERP_MASTER_PLAN.md
- DIRECTORY_STRUCTURE.md
- docs/01-architecture-and-stack.md
- docs/10-docker-vps-deployment.md
- docs/11-implementation-order.md
- docs/26-machine-readiness-and-dependency-bootstrap.md
- docs/28-frontend-stack-optimization-and-customer-experience.md
- docs/29-github-ci-cd-and-repository-governance.md
- docs/30-handler-communication-and-task-reporting.md
- docs/31-document-production-readiness-audit.md
- docs/32-document-coherence-and-cross-reference-audit.md

Rules:
- Tell the Handler in plain language what will be scaffolded and why before running commands.
- Minimize token usage: use targeted reads, summarize decisions, and do not paste generated framework files into chat.
- Run machine readiness checks first.
- Ask approval before downloading packages or installing system software.
- Do not create an extra wrapper folder.
- Do not manually write the Laravel framework skeleton.
- Do not manually write the Vite framework skeleton.
- Do not manually create vendor/ or node_modules/.
- Use official scaffolding commands:
  - backend: composer create-project laravel/laravel backend "^13.0"
  - frontend: npm create vite@latest frontend -- --template react
- Equivalent current official commands are allowed only if they create the planned stack.
- After scaffolding, make project-specific edits with normal file patches.
- If scaffolding fails, report the blocker and stop. Do not invent framework skeleton files manually.

After scaffolding, report:
- Commands run
- Files or folders created
- Any downloads requiring approval
- Any version mismatch against the plan
- Next recommended step
- Plain-language summary for the Handler
```

## 3. Backend Module Implementation Prompt

Use this when implementing one Laravel backend module.

```text
Implement the backend module:
[MODULE NAME]

Before editing files, read:
- SKILL.md
- ERP_MASTER_PLAN.md
- docs/02-backend-blueprint.md
- docs/04-database-schema-postgresql.md
- docs/05-api-contracts.md
- docs/08-permissions-and-security.md
- docs/15-business-logic-detailed-rules.md
- docs/25-existing-app-lessons-r1-to-r7.md

Implementation rules:
- Use Laravel 13 conventions.
- Use PostgreSQL-compatible migrations.
- Controllers must be thin.
- Business logic must go in Services.
- Validation must go in Form Requests.
- API output must go through Resources.
- Authorization must go through Policies.
- Important actions must write audit logs.
- Money must be stored as integer paisas.
- Workflows that affect stock, ledger, invoice, return, payment, fiscal year, or audit logs must use transactions.
- Payment allocation, WhatsApp message logs, carton/unit snapshots, last-price history, supplier invoice references, supplier batch tracking, expected sale rate, and purchase delivery details must be checked against docs/04, docs/05, docs/06, docs/07, and docs/15 before implementation.
- Add feature and unit tests.

After implementation, report:
- Files changed
- Tests added
- Commands run
- Any assumptions
```

## 4. Frontend Page Implementation Prompt

Use this when implementing one React page or page group.

```text
Implement the frontend page or page group:
[PAGE OR MODULE NAME]

Before editing files, read:
- SKILL.md
- docs/03-frontend-blueprint.md
- docs/06-page-and-route-plan.md
- docs/14-frontend-appearance-and-ux.md
- docs/22-design-system-and-theme-tokens.md
- docs/25-existing-app-lessons-r1-to-r7.md
- docs/28-frontend-stack-optimization-and-customer-experience.md

Implementation rules:
- Use React 19 with JavaScript JSX.
- Use Vite structure.
- Use React Router for routing.
- Use Tailwind CSS v4 through shared design tokens.
- Use Radix UI Primitives only through custom project wrappers.
- Use shared UI components from frontend/src/components/ui.
- Use AppIcon for icons.
- Use Motion only through shared wrappers.
- Use Recharts for standard report and dashboard charts through shared chart components.
- Do not make charts a separate source of financial truth.
- Use TanStack Table for complex tables and TanStack Virtual for large visible lists.
- Do not call Axios directly from pages.
- Use services for API calls.
- Use hooks for React Query data and mutations.
- Add loading, empty, error, success, and permission states.
- Preserve fast ERP entry behavior: keyboard-friendly party/product lookup, carton/unit entry, Bill Book field, last-price hints, supplier invoice reference warnings, payment allocation states, and WhatsApp generation states where relevant.
- Keep forms beginner-readable and DRY.
- Make tables compact, clear, sortable/filterable where useful.
- Respect theme and density settings.
- Respect customer/user preferences without bypassing permissions.
- Keep external telemetry optional and privacy-controlled.

After implementation, report:
- Files changed
- UI states implemented
- Tests added
- Browser checks performed
```

## 5. Business Logic Prompt

Use this for sales, purchases, stock, ledger, worker khata, tax, returns, or fiscal year behavior.

```text
Implement or review the business logic for:
[BUSINESS WORKFLOW]

Before editing files, read:
- docs/07-module-workflows.md
- docs/15-business-logic-detailed-rules.md
- docs/04-database-schema-postgresql.md
- docs/08-permissions-and-security.md
- docs/09-testing-and-qa.md

Rules:
- Business logic belongs in backend Services.
- React pages must not contain business rules.
- Posted records cannot be silently edited.
- Corrections use reversal, return, adjustment, or new journal entries.
- Stock changes only through stock_movements.
- Journals must balance.
- Fiscal year must be open before posting.
- Backend recalculates totals before posting.
- Audit logs are required for important actions.

Add tests for success and failure cases.
```

## 6. Database Schema Prompt

Use this before adding or changing database tables.

```text
Design and implement the PostgreSQL schema for:
[DATABASE FEATURE]

Before editing files, read:
- docs/04-database-schema-postgresql.md
- docs/15-business-logic-detailed-rules.md
- docs/16-customization-and-configuration.md

Rules:
- Use PostgreSQL-compatible Laravel migrations.
- Use clear foreign keys.
- Add indexes for search, reports, and relationships.
- Use soft deletes for critical business records.
- Money fields must be integer paisas.
- Do not store formatted money strings.
- Add audit-friendly timestamps and user/source fields where needed.
- Leave extension points for future enterprise features without forcing complexity into R1.

Also update docs if schema decisions change.
```

## 7. API Contract Prompt

Use this when creating or reviewing API endpoints.

```text
Create or review API endpoints for:
[API MODULE]

Before editing files, read:
- docs/05-api-contracts.md
- docs/02-backend-blueprint.md
- docs/08-permissions-and-security.md

Rules:
- API prefix is /api/v1.
- Use standard success and error envelopes.
- Use correct HTTP status codes.
- Use pagination metadata for list endpoints.
- Use Form Requests for write validation.
- Use Resources for output.
- Use Policies for authorization.
- Keep response field names stable.
- Add feature tests for success, validation error, forbidden, and not found cases.
```

## 8. Appearance And UX Prompt

Use this when designing or reviewing UI appearance.

```text
Design or review the UI for:
[PAGE OR MODULE]

Before editing files, read:
- docs/14-frontend-appearance-and-ux.md
- docs/22-design-system-and-theme-tokens.md
- docs/03-frontend-blueprint.md

Rules:
- The ERP should look like serious business software, not a landing page.
- Use sidebar, topbar, compact tables, clear forms, and professional spacing.
- Support light theme, dark theme plan, company brand tokens, and density settings.
- Use shared components and tokens.
- Avoid decorative hero sections, emoji icons, excessive gradients, and oversized app headings.
- Tables must support daily business use.
- Invoice entry must be fast and keyboard-friendly.
- Meet WCAG 2.2 AA as the target.

Return a concise UI plan and implementation notes.
```

## 9. Customization Prompt

Use this for module toggles, themes, custom fields, templates, dashboards, or report builder work.

```text
Implement or plan customization for:
[CUSTOMIZATION FEATURE]

Before editing files, read:
- docs/16-customization-and-configuration.md
- docs/22-design-system-and-theme-tokens.md
- docs/23-report-builder-and-custom-fields.md

Rules:
- Customization must be controlled through settings, metadata, templates, or permissions.
- Do not hardcode company-specific behavior.
- Every customization must have a safe default.
- Customization that affects money, stock, tax, permissions, reports, or workflows must be auditable.
- Backend must enforce module and plan limits, not only frontend.
```

## 10. Visual Analytics Prompt

Use this for dashboard charts, visual report aids, analytics pages, or chart exports.

```text
Implement or plan visual analytics for:
[REPORT OR ANALYTICS FEATURE]

Before editing files, read:
- SKILL.md
- docs/03-frontend-blueprint.md
- docs/05-api-contracts.md
- docs/06-page-and-route-plan.md
- docs/09-testing-and-qa.md
- docs/22-design-system-and-theme-tokens.md
- docs/27-visual-analytics-and-reporting.md

Rules:
- Charts are visual aids only. Backend reports and report tables remain the source of truth.
- Use the same filters for chart, table, print, and export.
- Use Recharts for standard R1 charts.
- Reserve Apache ECharts for later advanced BI or high-density analytics.
- Use Motion only through shared wrappers and never to obscure financial values.
- Money values are paisas from the API and rupees only at the UI edge.
- Financial visuals require financial report permission.
- Add loading, empty, error, no-data, permission, drilldown, and export states.
- Add tests for chart filters, permissions, and data-state behavior.
```

## 11. Monetization Prompt

Use this if building licensing, subscriptions, trials, plans, or limits.

```text
Plan or implement monetization for:
[MONETIZATION FEATURE]

Before editing files, read:
- docs/17-monetization-and-licensing.md
- docs/18-corporate-trust-security-and-compliance.md
- docs/20-support-onboarding-and-customer-success.md

Rules:
- Monetization must be optional.
- Private ERP mode must still work.
- Expired licenses must never destroy data.
- Admin data export must remain available.
- Plan limits must be enforced on the backend.
- Billing data must be separated from ERP operational data.
- Do not store card numbers in the ERP.
```

## 12. Security Review Prompt

Use this for security review.

```text
Review the security of:
[FEATURE OR MODULE]

Before reviewing, read:
- docs/08-permissions-and-security.md
- docs/18-corporate-trust-security-and-compliance.md
- docs/09-testing-and-qa.md

Check:
- Authentication
- Authorization
- Backend policies
- Input validation
- Output safety
- File upload safety if applicable
- Audit logs
- Secrets handling
- Export permissions
- Rate limiting where needed
- Tests for forbidden and validation failure cases

Report findings by severity and include exact files/lines when possible.
```

## 13. Reliability And Deployment Prompt

Use this for production, Docker, monitoring, backups, or incidents.

```text
Plan or implement reliability/deployment work for:
[OPERATIONS TASK]

Before editing files, read:
- docs/10-docker-vps-deployment.md
- docs/19-reliability-sre-and-incident-response.md
- docs/09-testing-and-qa.md
- docs/25-existing-app-lessons-r1-to-r7.md
- docs/26-machine-readiness-and-dependency-bootstrap.md
- docs/29-github-ci-cd-and-repository-governance.md
- docs/30-handler-communication-and-task-reporting.md
- docs/31-document-production-readiness-audit.md
- docs/32-document-coherence-and-cross-reference-audit.md

Rules:
- Production must use APP_DEBUG=false.
- PostgreSQL and Redis must not be publicly exposed.
- Check machine readiness before downloading, installing, building, testing, or starting services.
- Ask approval before installing system software.
- Backups must be scheduled and restorable.
- One-click local startup and readiness checks are product features.
- Startup must not perform restore, import, reconciliation, or destructive cleanup.
- Queue and scheduler must be monitored.
- Deployments need smoke checks.
- GitHub deployments must use protected branches, required checks, and staging/production environments where available.
- Critical alerts need runbooks.
- Rollback steps must be documented.
```

## 13A. GitHub CI/CD Governance Prompt

Use this for GitHub repository setup, branches, PR templates, issue templates, Actions, security scans, releases, or deployment approvals.

```text
Plan or implement GitHub governance for:
[GITHUB OR CI/CD TASK]

Before editing files, read:
- SKILL.md
- DIRECTORY_STRUCTURE.md
- docs/09-testing-and-qa.md
- docs/10-docker-vps-deployment.md
- docs/11-implementation-order.md
- docs/18-corporate-trust-security-and-compliance.md
- docs/19-reliability-sre-and-incident-response.md
- docs/29-github-ci-cd-and-repository-governance.md

Rules:
- Do not commit directly to main.
- Use protected branches for main and staging.
- Use pull requests before merge.
- Add least-privilege GitHub Actions permissions.
- Add backend, frontend, build, Docker, security, and deployment workflows as planned.
- Add PR template, issue templates, CODEOWNERS, and dependabot.yml.
- Do not commit secrets, env files, backups, database dumps, customer exports, logs, vendor, or node_modules.
- Use GitHub environments for staging and production secrets.
- Production deployment requires approval where available.
- Release tags and rollback notes are required for production releases.
- Minimize token usage and summarize workflow content instead of pasting full logs unless asked.
- Keep the Handler updated in plain language before changing GitHub files and after checks complete.
```

## 14. Testing Prompt

Use this when asking AI to write tests.

```text
Write tests for:
[FEATURE OR MODULE]

Before writing tests, read:
- docs/09-testing-and-qa.md
- docs/15-business-logic-detailed-rules.md
- The relevant backend/frontend docs for this module

Tests must cover:
- Successful path
- Validation failure
- Permission failure
- Not found or invalid id
- Important business failure
- Audit log where required
- Stock and journal correctness where relevant
- Frontend loading, empty, error, success, and permission states where relevant

Run the relevant test command and report results.
```

## 15. Documentation Update Prompt

Use this when a feature changes the plan.

```text
Update the Al-Ghani ERP documentation for:
[CHANGE]

Before editing docs, read:
- SKILL.md
- ERP_MASTER_PLAN.md
- DIRECTORY_STRUCTURE.md
- The affected docs under docs/
- docs/31-document-production-readiness-audit.md when the change affects production readiness or multiple docs
- docs/32-document-coherence-and-cross-reference-audit.md when adding, renaming, removing, or broadly changing docs

Update every affected document:
- Architecture
- Backend
- Frontend
- Database
- API
- Page routes
- Workflows
- Permissions
- Tests
- Deployment
- Customization
- Monetization
- Reliability
- Roadmap

Keep docs beginner-readable and English-only.
```

## 16. Code Review Prompt

Use this to ask AI for a strict review.

```text
Review the current changes for Al-Ghani ERP.

Before reviewing, read:
- SKILL.md
- ERP_MASTER_PLAN.md
- The docs relevant to the changed files
- docs/31-document-production-readiness-audit.md if the changes affect more than one layer or release readiness
- docs/32-document-coherence-and-cross-reference-audit.md if the changes affect documentation coherence, cross-references, or external references

Review priorities:
1. Data correctness
2. Security and permissions
3. Stock and accounting correctness
4. Missing tests
5. DRY/reusability issues
6. Beginner readability
7. UI/UX consistency
8. Production readiness

Return findings first, ordered by severity, with file and line references.
```

## 17. Full Implementation Prompt

Use this only when ready to begin actual app implementation.

```text
Begin implementing Al-Ghani ERP according to the documentation package.

Repository:
E:\dev\al-ghani-erp

Read all root docs and docs/01 through docs/32 first.

Start with R1 production core, but keep R0-R7 roadmap compatibility.

Scaffolding rules:
- Minimize token usage by using targeted reads and concise progress reports.
- Keep the Handler updated in simple non-technical language before starting, during major steps, when blocked, and when finished.
- Run machine readiness checks before dependency install, build, tests, migrations, or startup.
- Use official scaffolding for initial framework skeletons.
- Use Composer or the official Laravel installer for Laravel.
- Use npm/Vite scaffolding for React/Vite.
- Do not manually write the Laravel or Vite skeleton files.
- Do not manually create vendor/ or node_modules/.
- If official scaffolding fails, stop and report the blocker instead of inventing framework files.

Implementation order:
1. Repository foundation
2. Backend foundation
3. Frontend foundation
4. Identity, roles, settings
5. Parties and products
6. Stock foundation
7. Purchases
8. Sales
9. Returns
10. Accounting
11. Reports and exports
12. Audit, imports, backups
13. Production readiness
14. Productization roadmap

Do not skip tests. Do not invent alternate architecture. Do not create an extra wrapper folder. Follow GitHub governance before branch, PR, CI/CD, release, or deployment work. Keep the Handler informed with clear non-technical summaries.
```
