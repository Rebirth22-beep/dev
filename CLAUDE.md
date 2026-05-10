# Al-Ghani ERP Claude Instructions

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
- Legacy/source recap files, including `AlGhani_ERP_Complete_Recap.md` and `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md`, can be used for business requirements and workflow lessons only. They do not override the current Laravel/React/PostgreSQL/Redis plan.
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
