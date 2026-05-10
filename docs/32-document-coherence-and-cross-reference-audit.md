# 32 - Document Coherence and Cross-Reference Audit

Audit date: 2026-05-10

This document records the internal, external, and cross-reference audit for the Al-Ghani ERP documentation package.

The audit checks whether the documents agree with each other, whether every referenced planning document exists, whether the core decisions are repeated consistently, and whether external official references are reachable and current enough for implementation planning.

## 1. Audit Scope

Audited documents:

- Root docs: `SKILL.md`, `ERP_MASTER_PLAN.md`, `DIRECTORY_STRUCTURE.md`
- Legacy/source root docs: `AlGhani_ERP_Complete_Recap.md`, `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md`
- AI instruction mirror root docs: `CLAUDE.md`
- Split docs: `docs/01-architecture-and-stack.md` through `docs/31-document-production-readiness-audit.md`
- This audit report becomes `docs/32-document-coherence-and-cross-reference-audit.md`

Audit dimensions:

- Internal coherence: each document has one clear purpose, logical sections, and no obvious contradiction inside itself.
- Cross-document coherence: stack, root path, folder plan, release roadmap, setup rules, security rules, and Handler rules agree across docs.
- Cross-reference health: referenced split docs exist and indexes point to the right files.
- External coherence: official URLs are reachable and match the technology decisions.
- Implementation readiness: the docs tell an AI what to read, what to generate with official tools, what not to do manually, and what production gates must pass.

## 2. Automated Checks Run

Checks performed:

- Markdown file inventory.
- Heading inventory and H1 count.
- Split-doc reference extraction.
- Missing referenced document check.
- Master index comparison against actual docs.
- Stack keyword consistency scan.
- Roadmap keyword consistency scan.
- Money, tax, audit, backup, permission, idempotency, and Handler-rule consistency scan.
- External URL verification using official/public sources.
- ASCII-only scan.

Result summary:

- Root planning docs before this report: 3.
- Legacy/source root docs found: 2.
- AI instruction mirror root docs found: 1.
- Split docs before this report: 31.
- Split docs after this report: 32.
- Missing referenced split docs before this report: 0.
- H1 count problems before this report: 0.
- Non-ASCII text in the 32-doc planning package before this report: 0.
- Non-ASCII text in `AlGhani_ERP_Complete_Recap.md`: present because it is a legacy/source recap with em dashes and tree-style folder characters.
- `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md` is ASCII and source-safe after audit note insertion.
- `CLAUDE.md` mirrors the current reading order and implementation rules.
- External official URLs checked: reachable.
- Canonical URL updates applied during audit: yes.

## 3. Fixes Applied During Audit

2026-05-10 maintenance update:

- Active repo root updated to `E:\dev\al-ghani-erp`.
- README setup/status text updated to reflect that Laravel backend and React frontend scaffolds now exist.
- Claude/project prompt paths updated away from OneDrive and `C:\dev`.
- Handoff status updated so remaining backend work is API/module layering, not framework scaffolding.
- Business requirements from source recaps were promoted into database, API, backend, frontend, and route docs for payment allocation, WhatsApp message logs, carton/unit snapshots, last-price history, supplier invoice references, supplier batch tracking, expected sale rate, and purchase delivery details.

Earlier external-reference update:

The following external references were normalized to their current canonical destinations:

| Area | Old Pattern | Current Reference |
| --- | --- | --- |
| React Router | `https://reactrouter.com/docs` | `https://reactrouter.com/home` |
| TanStack Query | `https://tanstack.com/query/docs/docs` | `https://tanstack.com/query/latest/docs/framework/react/overview` |
| TanStack Table | `https://tanstack.com/table/docs/` | `https://tanstack.com/table/latest` |
| dnd-kit | `https://docs.dndkit.com/` | `https://dndkit.com/` |
| Sentry React data collection | no trailing slash | trailing slash canonical URL |
| GitHub Actions workflow syntax | older path | current workflows-and-actions reference path |
| GitHub Actions secure use | older security guide path | current secure-use reference path |
| GitHub environments | older deployment reference path | current workflows-and-actions deployments path |
| GitHub manage environments | older deployment management path | current deployment how-to path |
| Dependabot version updates | older path without `/en/` | current GitHub how-to path |
| CodeQL advanced setup | older code scanning path | current CodeQL how-to path |
| Dependency review | older supply-chain path | current dependency-review concept path |

No application code was created during the documentation audit.

## 4. Overall Coherence Result

Overall status: pass with maintenance updates required and recorded.

The package is internally coherent for a production-level ERP planning package. The main decisions are aligned:

- Repo root is `E:\dev\al-ghani-erp`.
- No extra `al-ghani-erp/` wrapper folder is allowed.
- Laravel backend and React frontend are separated under `backend/` and `frontend/`.
- Laravel/Vite skeletons must be created by official scaffolding commands, not manually invented by AI.
- PostgreSQL and Redis are the planned production data/cache/queue services.
- Money is stored as integer paisas.
- Frontend displays rupees only at UI, print, report, and export edges.
- Backend owns business truth for stock, ledgers, tax, reports, permissions, and posting.
- Frontend uses reusable services, hooks, shared components, design tokens, and permission-aware routes.
- R1 is a local-shop production core.
- R2 through R7 expand customization, monetization, enterprise controls, reliability, platform features, and global ERP features.
- Handler communication is required before start, during progress, when blocked, and at completion.

## 5. Root Document Audit

| Document | Internal Coherence | Cross-Reference Coherence | External Coherence | Result |
| --- | --- | --- | --- | --- |
| `SKILL.md` | Clear AI operating rules, stack, naming, frontend/backend rules, Handler rule, and reading order. | References key docs for frontend, business logic, setup, reports, GitHub, Handler, and audits. | No direct external URLs. | Pass. |
| `ERP_MASTER_PLAN.md` | Strong executive blueprint with goals, stack, architecture, modules, phases, acceptance, and index. | Lists every split doc through this audit after update. Links root reading order to production audit. | Official stack references verified and canonicalized where needed. | Pass. |
| `DIRECTORY_STRUCTURE.md` | Clear planned folder map for frontend, backend, Docker, scripts, GitHub, tests, and docs. | Planning docs tree is complete after update. Root hygiene rules align with GitHub/security docs. | No external URLs. | Pass. |
| `CLAUDE.md` | AI instruction mirror for tools that read Claude-style instructions. | Mirrors the current required reading order through doc 32 and repeats the current stack/rules. | No external URLs. | Pass as mirror; `SKILL.md` remains source of truth. |

## 6. Legacy Source Document Audit

| Document | Internal Coherence | Cross-Reference Coherence | External Coherence | Result |
| --- | --- | --- | --- | --- |
| `AlGhani_ERP_Complete_Recap.md` | Rich business recap with old Access, PyQt6, SQLite, inventory, sales, WhatsApp, worker, partner, tax, and report decisions. It is useful as source material but not coherent with the current web-stack implementation architecture. | Does not cross-reference the current planning package. A warning note was added at the top so future AI agents treat it as source requirements, not current architecture. | No external URLs requiring verification. Non-ASCII characters are present in the legacy recap. | Pass as source material; not a current implementation plan. |
| `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md` | Rich handoff recap with screen-by-screen UI behavior, sale/purchase/JV workflows, one-click setup, audit findings, live-project lessons, reports, PDFs, and cleanup rules. It is useful as source material but contains older active-project stack/path decisions. | Does not override the current planning package. A warning note was added at the top so future AI agents treat it as source workflow material, not current architecture. | No external URLs requiring verification. | Pass as source material; not a current implementation plan. |

Rules for these files:

- Use them to mine business requirements, old Access report names, workflow details, UI behavior, one-click lessons, and previous risk findings.
- Do not copy their old stack, old paths, old database choice, flat structure, or active-project architecture into the current ERP plan.
- If a business requirement from them becomes current scope, update the relevant split docs instead of relying on recap files alone.

## 7. Source Recap Improvement Map

Ignoring architecture contradictions, the recap files improve the current plan by adding detailed Al-Ghani workflow behavior.

Frontend improvements to carry forward:

- Sale Bill should have Cash/Credit mode, separate account code/name fields, optional manual customer detail fields, season segmented control, optional Bill Book number, sticky bottom totals, and confirmation shortcuts.
- Product entry should support code/name search, unique Tab autofill, keyboard dropdown navigation, product browser panel, content-sized columns, batch/expiry hints, and last-price context.
- Sale lines should auto-add the next empty line only after the current line can calculate, ignore extra blank lines on save/post, and allow total amount entry to reverse-calculate rate.
- Unit/carton dropdown should affect quantity, rate, stock deduction, and readable stock display such as cartons plus loose units.
- Purchase Entry should mirror useful Sale Bill behavior, including supplier search, product browser, sticky summary, supplier invoice short reference warning on post, product master price-change warning, and expected sale rate (`Avg.R`).
- Journal Voucher should use Access-inspired stacked sections, stable account search controls, debit/credit preview, post confirmation, and draft recovery.
- Product/account/customer/supplier/worker forms should open as compact in-app modal windows, not browser tabs.
- Tables across the ERP should size columns by content, avoid equal-width waste, fit pills/labels, and hide frontend decimal noise while preserving backend precision.
- Reports, ledgers, cash book, and bank book should consistently expose Print, PDF, CSV, date shortcuts, and custom filters.
- Dashboard should be a daily control screen with real API data only, quick date ranges, operational cards, receivable/payable aging, stock/expiry alerts, recent bills, and collapsed owner-only profit/cost sections.

Backend improvements to carry forward:

- Add or refine services for sale posting, purchase posting, JV posting, product lookup, price suggestions, batch allocation, payment allocation, report export, PDF generation, backup verification, and lookup management.
- Preserve account search as a first-class backend capability: code, name, mobile, unique-match behavior, and dealer overlap where an account can be both customer and supplier.
- Store optional physical Bill Book number separately from generated invoice number, and do not require duplicate validation if the business uses it as a manual reference.
- Store supplier invoice short reference as optional digits and warn on post when missing.
- Add product lookup endpoints that return pack, company/supplier, current stock, sale rate, batch/expiry hint, default batch, and last party price where authorized.
- Add purchase receiving logic for batch number, expiry, MRP/FRP/commission, expected sale rate, master-price change warnings, and partial shipments.
- Add report/PDF services that share filters with table reports and use readable A4/A5 layouts.
- Add lookup editor APIs for packing sizes, product categories/goods types, cities, areas, and crop seasons.
- Keep backend decimal/money precision authoritative even when frontend display rounds or hides decimals.
- Convert old audit findings into safeguards: locked sequences, transaction rollback, no N+1 lookups, private uploads, encrypted backups, restore verification, authenticated health, CSRF/login throttling, CSV formula escaping, and no editing posted records without controlled reversal.

Business logic improvements to carry forward:

- Cash sale without party posts and prints as `Cash Sale`; credit sale requires a selected party.
- Cash sale with selected party may post to that party ledger.
- Party search and product search should support unique Tab autofill and picker fallback when ambiguous.
- FIFO batch selection is default, but manual batch override is allowed with permission/audit.
- Stock is deducted in base units even when the user sells cartons/packs.
- Product master price changes during purchase need explicit warning.
- Expected sale rate (`Avg.R`) supports expected-vs-actual profit reporting.
- Sale return restocks and credits customer balance correctly.
- Purchase return cannot exceed original purchase quantity when linked and must post the correct cash/bank/supplier settlement side.
- Posted bills cannot be casually deleted; replacement/edit must be owner-confirmed and audited.
- Draft recovery should exist for sale and JV forms and clear after successful save/post.
- Net Sale/Sales income account, Purchase account, Cash account, and default Bank account must be configured before posting can be trusted.
- Multiple bank accounts are allowed; the configured default bank is only a default, not the only bank account.
- Dashboard unpaid logic should use net amount minus received amount, not only sale type.
- Receivable/payable logic should come from ledger balances and role flags, not fixed account-type names only.
- Stock drift between item master and batch totals must be reconciled before go-live.

Docs that should receive these details when promoted from source material:

- Frontend UI details: `docs/03-frontend-blueprint.md`, `docs/06-page-and-route-plan.md`, `docs/14-frontend-appearance-and-ux.md`
- Backend/service details: `docs/02-backend-blueprint.md`, `docs/05-api-contracts.md`, `docs/10-docker-vps-deployment.md`
- Business rules: `docs/07-module-workflows.md`, `docs/15-business-logic-detailed-rules.md`
- Database rules: `docs/04-database-schema-postgresql.md`
- Reports/PDFs/analytics: `docs/23-report-builder-and-custom-fields.md`, `docs/27-visual-analytics-and-reporting.md`
- Safety/audit/testing: `docs/08-permissions-and-security.md`, `docs/09-testing-and-qa.md`, `docs/19-reliability-sre-and-incident-response.md`

## 8. Split Document Audit

| Document | Internal Coherence | Cross-Reference Coherence | External Coherence | Result |
| --- | --- | --- | --- | --- |
| `docs/01-architecture-and-stack.md` | Architecture, stack, flows, production gates, and compatibility notes are consistent. | Aligns with master stack, backend/frontend/database/API docs, and GitHub governance. | No direct external URLs. | Pass. |
| `docs/02-backend-blueprint.md` | Backend layers, module files, services, policies, jobs, tests, and hardening rules are coherent. | Aligns with database, API, permissions, workflows, testing, and AI prompts. | No direct external URLs. | Pass. |
| `docs/03-frontend-blueprint.md` | Frontend rules, components, routes, state, services, hooks, tests, and hardening are coherent. | Aligns with appearance, design tokens, pages, reports, stack optimization, and AI prompts. | No direct external URLs. | Pass. |
| `docs/04-database-schema-postgresql.md` | Tables, indexes, money, fiscal year, tax, audit, integrity, and migration safety are coherent. | Aligns with backend services, API, workflows, reports, and testing. | No direct external URLs. | Pass. |
| `docs/05-api-contracts.md` | Envelopes, endpoints, errors, analytics, reports, idempotency, and versioning are coherent. | Aligns with backend, frontend services, permissions, reports, and production hardening. | No direct external URLs. | Pass. |
| `docs/06-page-and-route-plan.md` | Page-by-page route plan is coherent and includes production page contract. | Aligns with frontend blueprint, API, permissions, testing, and reports. | No direct external URLs. | Pass. |
| `docs/07-module-workflows.md` | Workflows for sales, purchase, stock, ledgers, reports, setup, import/export, and backups are coherent. | Aligns with business rules, database, backend, API, testing, and deployment docs. | No direct external URLs. | Pass. |
| `docs/08-permissions-and-security.md` | Roles, permissions, backend security, frontend behavior, audit, and identity hardening are coherent. | Aligns with backend policies, frontend guards, reports, GitHub, compliance, and tests. | No direct external URLs. | Pass. |
| `docs/09-testing-and-qa.md` | Test types, required scenarios, manual QA, CI, trust checks, and release gates are coherent. | Aligns with every implementation layer and GitHub governance. | No direct external URLs. | Pass. |
| `docs/10-docker-vps-deployment.md` | Local, one-click, production, smoke, rollback, monitoring, and hardening are coherent. | Aligns with readiness, reliability, GitHub, testing, and Handler docs. | Localhost examples are local references, not external dependencies. | Pass. |
| `docs/11-implementation-order.md` | Build sequence is coherent from readiness through productization. | Aligns with roadmap, setup, GitHub, testing, reports, and audits. | No direct external URLs. | Pass. |
| `docs/12-enterprise-roadmap.md` | Enterprise features are clearly delayed until core stability and remain toggle/permission-based. | Aligns with R1-R7 roadmap, reports, database extension points, and BI docs. | No direct external URLs. | Pass. |
| `docs/13-beginner-glossary.md` | Terms are plain-English and now include production audit concepts. | Supports Handler and beginner readability across all docs. | No direct external URLs. | Pass. |
| `docs/14-frontend-appearance-and-ux.md` | UX, density, theme, tables, forms, reports, accessibility, and production appearance are coherent. | Aligns with frontend blueprint, design tokens, visual analytics, and customization. | Motion URL verified. | Pass. |
| `docs/15-business-logic-detailed-rules.md` | Business rules and invariants are coherent for sales, purchases, returns, stock, ledger, worker, tax, fiscal year, imports, exports. | Aligns with workflows, backend services, database constraints, tests, and API errors. | No direct external URLs. | Pass. |
| `docs/16-customization-and-configuration.md` | Settings, module toggles, appearance, print, custom fields, reports, setup, and safety rules are coherent. | Aligns with design tokens, report builder, permissions, monetization, and setup docs. | No direct external URLs. | Pass. |
| `docs/17-monetization-and-licensing.md` | Product packaging, licensing, plan enforcement, private mode, and trust rules are coherent. | Aligns with customization, support, compliance, permissions, and roadmap docs. | No direct external URLs. | Pass. |
| `docs/18-corporate-trust-security-and-compliance.md` | Trust, security governance, privacy, evidence, GitHub security, payment note, and trust evidence are coherent. | Aligns with permissions, GitHub, reliability, support, and testing. | No direct external URLs. | Pass. |
| `docs/19-reliability-sre-and-incident-response.md` | SLIs/SLOs, monitoring, alerts, runbooks, incidents, recovery, release safety, and drills are coherent. | Aligns with Docker, GitHub, support, testing, and Handler docs. | No direct external URLs. | Pass. |
| `docs/20-support-onboarding-and-customer-success.md` | Onboarding, support, knowledge base, release notes, communication, export promise, and handoff are coherent. | Aligns with monetization, reliability, GitHub release, setup, and Handler docs. | No direct external URLs. | Pass. |
| `docs/21-release-roadmap-r0-to-r7.md` | Roadmap stages and expansion rule are coherent and do not skip core correctness. | Aligns with architecture, implementation order, existing-app lessons, enterprise, reliability, and support docs. | No direct external URLs. | Pass. |
| `docs/22-design-system-and-theme-tokens.md` | Tokens, components, motion, charts, theme storage, and design-system rules are coherent. | Aligns with frontend appearance, frontend blueprint, customization, and visual analytics. | No direct external URLs. | Pass. |
| `docs/23-report-builder-and-custom-fields.md` | Report builder phases, saved views, custom fields, permissions, storage, and production safety are coherent. | Aligns with visual analytics, customization, reports, API, permissions, and tests. | No direct external URLs. | Pass. |
| `docs/24-ai-implementation-prompts.md` | Prompt library is coherent and includes setup, backend, frontend, business, database, API, UX, customization, analytics, monetization, security, reliability, GitHub, testing, docs, review, and full implementation. | References all required docs and now includes docs through `32`. | No direct external URLs. | Pass. |
| `docs/25-existing-app-lessons-r1-to-r7.md` | Existing-app lessons and "what not to copy" rules are coherent. | Aligns with frontend, backend, reports, one-click setup, roadmap, and production architecture. | No direct external URLs. | Pass. |
| `docs/26-machine-readiness-and-dependency-bootstrap.md` | Machine check, official scaffolding, dependency install, reports, failure handling, and safety rules are coherent. | Aligns with Docker, implementation order, AI prompts, GitHub, and Handler docs. | No direct external URLs. | Pass. |
| `docs/27-visual-analytics-and-reporting.md` | Motion definition, chart stack, routes, APIs, backend files, chart types, accessibility, performance, exports, and governance are coherent. | Aligns with frontend blueprint, report builder, API, database, testing, and design tokens. | Motion, Recharts, ECharts, and D3 URLs verified. | Pass. |
| `docs/28-frontend-stack-optimization-and-customer-experience.md` | Frontend library choices, alternatives, performance, observability, flags, testing, file additions, and experience rules are coherent. | Aligns with frontend blueprint, appearance, design tokens, visual analytics, GitHub, and testing. | External URLs verified and canonicalized where needed. | Pass. |
| `docs/29-github-ci-cd-and-repository-governance.md` | Branches, PRs, workflows, security, environments, releases, rollback, artifacts, and AI rules are coherent. | Aligns with testing, Docker, compliance, reliability, support, and audit docs. | GitHub URLs verified and canonicalized where needed. | Pass. |
| `docs/30-handler-communication-and-task-reporting.md` | Handler communication rules are coherent and practical. | Aligns with AI prompts, setup, GitHub, deployment, release, incident, and audit docs. | No direct external URLs. | Pass. |
| `docs/31-document-production-readiness-audit.md` | Production-readiness audit index is coherent and now includes this audit report. | Aligns root docs, split docs, production gates, and maintenance rule. | No direct external URLs. | Pass. |
| `docs/32-document-coherence-and-cross-reference-audit.md` | This audit report records the current coherence state and maintenance rules. | Must remain listed in root indexes and doc 31. | Uses no external URLs beyond references already audited in other docs. | Pass. |

## 9. Cross-Reference Audit Results

Split-doc references:

- All referenced `docs/NN-name.md` files exist.
- No missing referenced split docs were found.
- `ERP_MASTER_PLAN.md` lists all split docs after this audit.
- `DIRECTORY_STRUCTURE.md` includes all split docs in the planned tree after this audit.
- `docs/31-document-production-readiness-audit.md` includes all split docs after this audit.
- `docs/24-ai-implementation-prompts.md` instructs full implementation to read docs `01` through `32` after this audit.

Root references:

- `SKILL.md`, `ERP_MASTER_PLAN.md`, and `DIRECTORY_STRUCTURE.md` agree on the root path.
- `SKILL.md`, `ERP_MASTER_PLAN.md`, and `DIRECTORY_STRUCTURE.md` agree that `frontend/`, `backend/`, `docker/`, `docs/`, and `.github/` live directly under the root, with `scripts/` planned for one-click setup and readiness tooling.
- `README.md`, `.env.example`, `frontend/`, `backend/`, Docker files, and `.github/PULL_REQUEST_TEMPLATE.md` now exist. `scripts/` and most GitHub workflow files remain planned target files.
- `AlGhani_ERP_Complete_Recap.md` is not part of the implementation index. It is a source/legacy recap only.
- `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md` is not part of the implementation index. It is a source/handoff recap only.
- `CLAUDE.md` is not part of the implementation index. It is an AI instruction mirror only.

## 10. External Reference Audit Results

External references verified as reachable:

- Laravel 13 release notes.
- React 19.2 announcement.
- Vite guide.
- Tailwind CSS v4 announcement.
- PostgreSQL 18 release note.
- Redis 8 documentation.
- Motion and Motion for React.
- React Router.
- Radix UI Primitives.
- TanStack Query, Table, and Virtual.
- Recharts.
- Apache ECharts.
- Vitest.
- Playwright.
- GSAP.
- React Spring.
- AutoAnimate.
- date-fns.
- dnd-kit.
- MSW.
- axe-core.
- Sentry React data collection.
- Core Web Vitals.
- D3.
- GitHub rulesets, Actions workflow syntax, secure use, environments, Dependabot, CodeQL, and dependency review docs.

External coherence notes:

- Laravel 13 supports PHP 8.3 through 8.5, so PHP 8.4 in the plan is coherent.
- The React 19.2 official blog exists, so React 19 planning is coherent.
- PostgreSQL 18 and Redis 8 official references exist and match the planned database/cache choices.
- Motion is correctly treated as the Motion library from `motion.dev`, not a vague animation term.
- GitHub documentation paths changed for several pages; this audit updated the docs to the current canonical paths.

## 11. Internal Coherence Findings

No blocking internal contradictions were found.

Strong internal patterns:

- "Backend owns truth" is repeated consistently.
- "Frontend services/hooks/components stay reusable" is repeated consistently.
- "Money is paisas in storage and rupees at display edges" is repeated consistently.
- "R1 is production core, later releases expand without forcing complexity" is repeated consistently.
- "Official scaffolding before custom edits" is repeated consistently.
- "Handler updates are required and non-technical first" is repeated consistently.

Watch items:

- The directory structure is a planned target, not current filesystem reality. Future AI agents must not treat all planned paths as already existing.
- Actual scaffold now exists for `backend/` and `frontend/`, but many module files remain planned only. Future AI agents must check the filesystem before claiming a file exists.
- Business rules promoted from recap files now create planned schema/API/service/page requirements that may not yet exist in code.
- `AlGhani_ERP_Complete_Recap.md` has useful business requirements but an outdated desktop architecture. Future AI agents must not treat it as the active stack.
- `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md` has valuable current workflow details but old active-project stack/path assumptions. Future AI agents must mine workflow details, not stack decisions.
- `CLAUDE.md` must stay synchronized when reading order or core implementation rules change.
- External version references can drift. Recheck official docs before dependency installation or framework upgrades.
- Application scaffold now exists. Future audits must compare docs against actual frontend/backend files, not only planning-doc coherence.
- New split docs must be added to `ERP_MASTER_PLAN.md`, `DIRECTORY_STRUCTURE.md`, `docs/24-ai-implementation-prompts.md`, `docs/31-document-production-readiness-audit.md`, and this audit approach.

## 12. Production Coherence Gates

Before implementation starts:

- Read `SKILL.md`, `ERP_MASTER_PLAN.md`, `DIRECTORY_STRUCTURE.md`, `docs/31-document-production-readiness-audit.md`, and this audit.
- Confirm stack and root path still match.
- Confirm official scaffolding commands are still current.
- Confirm no new docs are missing from indexes.
- If using recap source files, extract only workflow/business details and then update the proper split docs.

Before a module is implemented:

- Confirm page plan, backend plan, database plan, API contract, permissions, tests, and workflow docs all cover the module.
- Confirm the module has a Handler-facing explanation.
- Confirm production gates are not split across docs without a clear source of truth.

Before a release:

- Re-run cross-reference checks.
- Re-run external URL checks for docs used in dependency or deployment decisions.
- Re-run ASCII and heading checks.
- Confirm GitHub, deployment, testing, backup, restore, and Handler docs agree.

## 13. Audit Maintenance Rule

When any document is added, removed, renamed, or materially changed:

- Update root indexes.
- Update doc 31.
- Update AI prompts if reading order or implementation scope changes.
- Re-run missing-reference checks.
- Re-run external URL checks if external sources changed.
- Record whether the change affects production gates.
