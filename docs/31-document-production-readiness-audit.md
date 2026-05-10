# 31 - Document Production Readiness Audit

This document is the one-by-one production audit for the planning package. It tells the AI, developer, and Handler what each document must prove before implementation is treated as production-minded.

Production level means the plan is clear enough for an AI developer to build from it, safe enough for real customer data, and complete enough for a reputation-conscious company to operate, support, maintain, and improve.

## 1. How To Use This Audit

Use this file when:

- starting a new implementation pass
- changing a major framework, folder path, workflow, module, or release rule
- preparing a release checklist
- reviewing whether the docs still agree with each other
- explaining progress to the Handler

Rules:

- Read the master plan first.
- Read this audit second for broad documentation reviews.
- Check each document against its required proof.
- If one document changes a production rule, update the linked documents that depend on it.
- Do not mark a feature production-ready until its frontend, backend, database, API, permissions, testing, deployment, support, and Handler communication rules are all covered.

## 2. Root Document Audit

| Document | Production Role | Required Proof |
| --- | --- | --- |
| `SKILL.md` | AI operating rules for the whole repo | Stack, repo root, DRY rules, official scaffolding rule, setup-first rule, Handler communication rule, and required reading order are present. |
| `DIRECTORY_STRUCTURE.md` | Planned file map for implementation | Frontend, backend, Docker, scripts, reports, tests, GitHub files, and docs are directly under the repo root with no extra wrapper folder. |
| `ERP_MASTER_PLAN.md` | Executive blueprint and index | Product goals, stack, phases, acceptance rules, split doc index, and production gates are linked. |
| `README.md` | Human quick-start and current status | Current repo path, scaffold status, safe setup order, and links to planning docs are accurate. |
| `HANDOFF_FOR_NEXT_SESSION.md` | Session state handoff | Current path, scaffold status, pending work, and next-session prompt match actual project state. |

## 3. Source And Mirror Document Audit

| Document | Production Role | Required Proof |
| --- | --- | --- |
| `AlGhani_ERP_Complete_Recap.md` | Legacy/source business recap | Marked as source material only; useful business requirements can be promoted into split docs, but old desktop architecture does not override the current plan. |
| `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md` | Current thread source/handoff recap | Marked as source material only; workflow, UI, audit, and operational lessons can be promoted into split docs, but old path/stack assumptions do not override the current plan. |
| `CLAUDE.md` | AI instruction mirror | Mirrors current reading order and project rules; `SKILL.md` remains the source of truth. |

## 4. Split Document Audit

| Document | Production Role | Required Proof |
| --- | --- | --- |
| `docs/01-architecture-and-stack.md` | System architecture source of truth | Defines Laravel API, React SPA, PostgreSQL, Redis, Docker, queues, caching, reporting, and integration boundaries. |
| `docs/02-backend-blueprint.md` | Backend implementation guide | Defines controllers, requests, resources, policies, services, repositories, transactions, jobs, audit logs, errors, and backend tests. |
| `docs/03-frontend-blueprint.md` | Frontend implementation guide | Defines routes, components, state, services, hooks, forms, page states, printing/export, visual analytics, and frontend tests. |
| `docs/04-database-schema-postgresql.md` | Data design source of truth | Defines tables, relationships, indexes, constraints, money storage, fiscal years, tax, audit logs, and migration safety. |
| `docs/05-api-contracts.md` | API source of truth | Defines `/api/v1` endpoints, envelopes, errors, pagination, filters, idempotency, rate limits, permissions, and versioning. |
| `docs/06-page-and-route-plan.md` | Page-by-page frontend route map | Every planned page has route, purpose, permission, data source, state behavior, and test scenario. |
| `docs/07-module-workflows.md` | Business workflow source of truth | Sales, purchases, stock, accounting, reports, settings, imports, backups, and audit flows are described in order. |
| `docs/08-permissions-and-security.md` | Security and access rules | Roles, permissions, backend enforcement, frontend behavior, audit logs, data protection, and production identity rules are present. |
| `docs/09-testing-and-qa.md` | Test strategy and release gates | Unit, feature, integration, frontend, accessibility, security, performance, backup restore, and manual QA checks are listed. |
| `docs/10-docker-vps-deployment.md` | Local and production deployment guide | Local setup, Docker services, VPS deployment, Nginx, HTTPS, PostgreSQL, Redis, queues, backups, monitoring, smoke checks, and rollback are covered. |
| `docs/11-implementation-order.md` | Build sequence | Starts with setup/foundation, then auth/settings, trading, stock, accounting, reports, production readiness, and roadmap work. |
| `docs/12-enterprise-roadmap.md` | Future enterprise expansion | Approvals, branches, warehouses, BI, integrations, customization, scale, and enterprise controls are planned without blocking the core. |
| `docs/13-beginner-glossary.md` | Plain-English glossary | Technical and ERP terms are understandable for beginner developers and Handler review. |
| `docs/14-frontend-appearance-and-ux.md` | Appearance and UX source of truth | Layout, themes, density, responsive behavior, forms, tables, navigation, dashboards, and customization are defined. |
| `docs/15-business-logic-detailed-rules.md` | Detailed ERP business rules | Posting, cancellation, returns, stock, accounting, worker khata, tax, fiscal years, and reports have strict rules. |
| `docs/16-customization-and-configuration.md` | Customer configuration plan | Company settings, modules, fields, print templates, themes, permissions, tax, and rollout configuration are planned. |
| `docs/17-monetization-and-licensing.md` | Commercial product plan | Editions, licensing, billing, feature gates, trials, renewals, support tiers, and customer trust rules are covered. |
| `docs/18-corporate-trust-security-and-compliance.md` | Corporate trust plan | Compliance posture, data handling, retention, auditability, support access, privacy, and vendor confidence are addressed. |
| `docs/19-reliability-sre-and-incident-response.md` | Reliability and incident guide | Uptime, logging, monitoring, backups, restores, alerts, incidents, recovery, and post-incident review are covered. |
| `docs/20-support-onboarding-and-customer-success.md` | Support and onboarding plan | Customer onboarding, training, help, issue handling, support records, renewal support, and reputation practices are planned. |
| `docs/21-release-roadmap-r0-to-r7.md` | Full release roadmap | R1 through R7 scope, dependencies, quality gates, customer value, and later enterprise growth are clear. |
| `docs/22-design-system-and-theme-tokens.md` | Design system guide | Tokens, components, themes, spacing, typography, colors, density, accessibility, and dark mode rules are defined. |
| `docs/23-report-builder-and-custom-fields.md` | Custom reporting and fields | Report builder, filters, saved views, custom fields, exports, permissions, and safe customization are planned. |
| `docs/24-ai-implementation-prompts.md` | AI prompt library | Prompts require reading docs, using official generators, minimizing token waste, asking when needed, and explaining to Handler. |
| `docs/25-existing-app-lessons-r1-to-r7.md` | Lessons from existing app folders | Useful frontend, backend, report, setup, and operations lessons are captured without copying weak patterns. |
| `docs/26-machine-readiness-and-dependency-bootstrap.md` | Machine readiness and bootstrap | Checks PHP, Composer, Node, npm, PostgreSQL, Redis, Docker, Git, ports, env, dependencies, and safe install order. |
| `docs/27-visual-analytics-and-reporting.md` | Visual reports and charts | Report dashboards, chart types, drilldowns, filters, exports, backend-owned totals, and analytics quality rules are defined. |
| `docs/28-frontend-stack-optimization-and-customer-experience.md` | Frontend stack optimization | Component, table, chart, animation, state, accessibility, performance, and customer experience choices are justified. |
| `docs/29-github-ci-cd-and-repository-governance.md` | GitHub and delivery governance | Branch protection, PRs, CI checks, CodeQL, Dependabot, environments, releases, rollback, and repository hygiene are planned. |
| `docs/30-handler-communication-and-task-reporting.md` | Handler communication rules | Start, progress, blocked, risk, completion, and release messages are simple, non-technical, and required. |
| `docs/31-document-production-readiness-audit.md` | Audit index for all docs | Every document has a production role and required proof. |
| `docs/32-document-coherence-and-cross-reference-audit.md` | Coherence and cross-reference audit report | Internal coherence, external references, cross-document links, and maintenance risks are recorded. |

## 5. Cross-Document Production Gates

Before application code starts:

- `SKILL.md`, `DIRECTORY_STRUCTURE.md`, `ERP_MASTER_PLAN.md`, and docs `01` through `32` must agree on root path, stack, setup order, and implementation order.
- The official scaffolding rule must be followed for Laravel and Vite.
- Machine readiness checks must run before dependency install, build, test, or dev server startup.
- Handler must receive a simple explanation of what will happen before the work begins.

When application scaffold exists:

- Documentation must clearly separate planned target files from files that already exist.
- `README.md`, `HANDOFF_FOR_NEXT_SESSION.md`, and `docs/32` must be updated when scaffold status changes.
- A docs-only audit must not require editing backend, frontend, config, dependency, generated, `vendor/`, or `node_modules/` files.
- Any business rule promoted from recap files must be reflected in database, API, backend, frontend, route, test, and report docs before implementation starts.

Before a module is called ready:

- Frontend page plan exists.
- Backend controller/request/service/resource/policy plan exists.
- Database tables, constraints, and indexes are documented.
- API endpoint and response shape are documented.
- Permission rule is documented.
- Tests are documented.
- Audit log rule is documented where the module changes business records.
- Handler completion message explains what changed in plain language.

Before production release:

- CI passes.
- Build passes.
- Tests pass.
- Security checks pass.
- Backup and restore check passes.
- Production `.env` is reviewed without exposing secrets.
- HTTPS, firewall, logs, queues, scheduler, and monitoring are checked.
- Rollback path is documented and tested.
- Handler receives a release summary, risk summary, and next action summary.

## 6. AI Maintenance Rule

When an AI changes any plan document, it must ask itself:

- Did this change affect another document?
- Did this change affect setup, security, testing, deployment, permissions, or Handler communication?
- Did this change introduce a new path that must be added to `DIRECTORY_STRUCTURE.md`?
- Did this change introduce a new page that must be added to route, frontend, API, permission, and test docs?
- Did this change introduce a new backend module that must be added to database, API, permission, test, and workflow docs?

If yes, update the related documents in the same pass.
