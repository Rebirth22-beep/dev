# 28 - Frontend Stack Optimization and Customer Experience

This document reviews the frontend framework and library choices for Al-Ghani ERP.

The goal is to keep the app fast, customizable, professional, accessible, and easy for AI or human developers to implement without guessing.

## 1. Production Frontend Principle

The frontend must protect four things:

- Efficiency: daily screens must be fast for repeated business use.
- Customization: company branding, density, columns, filters, dashboards, and reports must be configurable.
- Customer agency: customers must keep control over workflows, data, exports, reports, and privacy.
- Experience: the ERP should feel serious, stable, clear, and comfortable for long work sessions.

The stack should be headless or unstyled where possible. This keeps behavior strong while leaving appearance under our control.

## 2. Correct Motion Decision

The Motion library is the one from:

```text
https://motion.dev/
```

For React, use:

```js
import { motion } from "motion/react";
```

Motion for React is the modern continuation of what many developers still call Framer Motion.

Decision:

- Keep Motion for React.
- Use it only through shared wrappers.
- Use CSS transitions for tiny hover, focus, color, and opacity changes.
- Do not add GSAP to the ERP core.
- Do not add React Spring to the ERP core.
- Do not add AutoAnimate to the ERP core unless a specific list/table reorder use case proves it is cleaner than Motion.

Why:

- Motion fits React state and component patterns.
- Motion supports layout and exit animations that are useful for modals, drawers, tabs, and route transitions.
- Motion is easier to centralize than page-local CSS animation hacks.
- GSAP is powerful but better for marketing sites, games, complex storytelling, or timeline-heavy animation.
- React Spring is useful for physics-heavy interactions, but the ERP does not need that as a standard.
- AutoAnimate is useful for quick list transitions, but it is less explicit and easier to overuse.

Rules:

- Motion must not animate financial truth in a way that makes numbers hard to read.
- Motion must not slow down invoice entry, report filtering, or table navigation.
- Motion must respect reduced-motion preferences.
- Motion must be disabled in print and PDF output.

## 3. Required Frontend Stack Additions

These choices should be part of the production plan:

| Need | Library or framework | Why it helps |
| --- | --- | --- |
| Routing | React Router | Protected routes, nested layouts, route errors, lazy route loading |
| Accessible primitives | Radix UI Primitives | Unstyled accessible dialogs, dropdowns, tabs, tooltips, popovers, selects |
| Server state | TanStack Query | Caching, refetching, invalidation, pagination, optimistic updates |
| Tables | TanStack Table | Headless sorting, filtering, grouping, column visibility, row selection |
| Large lists | TanStack Virtual | Fast rendering for big report tables and long lookup lists |
| Forms | React Hook Form | Efficient form state for invoice and settings screens |
| Validation | Zod | Shared client validation schemas and safe parsing |
| Dates | date-fns | Modular date formatting, fiscal date helpers, report ranges |
| Charts | Recharts | Standard dashboard/report charts |
| Advanced charts | Apache ECharts | Later BI dashboards, heatmaps, large analytical charts |
| Drag/drop | dnd-kit | Later dashboard widgets, saved report layout, column ordering |
| Unit/component tests | Vitest | Vite-native tests |
| API mocking | MSW | Mock real HTTP behavior in tests and local UI development |
| Browser tests | Playwright | End-to-end workflow checks across browsers |
| Accessibility tests | axe-core | Automated WCAG-focused checks |
| Error monitoring | Sentry or private equivalent | Optional production error visibility with strict privacy settings |

## 4. What Not To Add By Default

Do not add these to the core unless a future phase proves the need:

- Next.js: not needed for the private ERP app shell. Useful only for public marketing, docs, or customer portal SEO.
- Angular: powerful, but too heavy and TypeScript-first for the current beginner-readable plan.
- Vue/Nuxt/Svelte/SvelteKit: good frameworks, but switching would split the plan and ecosystem.
- Material UI or Ant Design: fast to start, but too opinionated for a custom ERP identity.
- shadcn/ui as a full system: useful as reference patterns, but the app should own its components.
- GSAP: not needed for daily ERP screens.
- React Spring: not needed for standard ERP motion.
- AG Grid Enterprise: useful later only if licensing and advanced grid needs justify it.
- External feature-flag SaaS as a hard dependency: private ERP mode should work without outside services.

## 5. Routing Optimization

Use React Router for:

- Public auth routes.
- Protected app routes.
- Role and permission route guards.
- Nested module routes.
- Route-level error boundaries.
- Lazy loading by module.

Rules:

- Route constants live in one place.
- Sidebar navigation reads route constants and permissions.
- Heavy modules such as analytics, reports, settings, and imports use lazy route loading.
- Route errors show a friendly page and log technical details through the error reporter.

## 6. Table And Report Performance

Tables are the ERP's main work surface.

Use TanStack Table for:

- Sorting.
- Filtering.
- Column visibility.
- Column order.
- Row selection.
- Grouping later.
- Saved table preferences.

Use TanStack Virtual for:

- Large report tables.
- Large product lookup lists.
- Party lookup lists.
- Stock movement history.
- Export history.
- Audit log lists.

Rules:

- Small tables can use normal pagination.
- Large tables use backend pagination first.
- Very large visible lists use virtualization.
- Never render thousands of rows at once when only a small part is visible.
- Saved columns, density, order, and widths must be user preferences, not hardcoded page behavior.

## 7. Accessibility And Custom UI

Use Radix UI Primitives under custom components for:

- Dialog.
- AlertDialog.
- DropdownMenu.
- Popover.
- Tabs.
- Tooltip.
- Select.
- Checkbox.
- Switch.
- RadioGroup.
- ScrollArea where useful.

Why:

- Radix is unstyled, so the ERP keeps full visual control.
- Radix handles difficult accessibility details such as focus management and keyboard behavior.
- Radix can be wrapped in beginner-readable components under `frontend/src/components/ui`.

Rules:

- Do not expose Radix directly inside pages.
- Pages use project components such as `Modal`, `Tabs`, `Select`, and `Tooltip`.
- Accessibility labels must be written in the wrapper component or page.
- Use axe-core and Playwright to test important flows.

## 8. Customer Customization And Agency

Customer-controlled frontend settings:

- Theme mode.
- Brand color.
- Logo.
- Sidebar mode.
- Density.
- Dashboard widgets.
- Report filters.
- Report columns.
- Table column visibility.
- Table column order.
- Table page size.
- Print template.
- Date format.
- Fiscal-year default.
- Landing page after login by role.

Rules:

- Customization must be stored as settings or user preferences.
- Defaults must work without customization.
- Admin can reset broken appearance settings.
- User preferences must not bypass permissions.
- Customers must be able to export their business data.
- External telemetry must be optional and privacy-controlled.

## 9. Frontend Performance Rules

Apply these rules from the beginning:

- Use route-level lazy loading for large modules.
- Import directly from libraries instead of broad barrel imports when practical.
- Lazy-load chart libraries, export helpers, and advanced analytics.
- Use TanStack Query cache keys consistently.
- Use `useDeferredValue` for expensive search/filter UI where typing must stay responsive.
- Use `startTransition` for non-urgent UI state updates.
- Keep Zustand for small shared UI/auth/settings state only.
- Do not store server lists in Zustand.
- Memoize expensive table cell renderers only when there is measured value.
- Avoid defining React components inside other components.
- Avoid creating new object or array props repeatedly inside large tables.
- Keep localStorage data versioned and small.
- Measure Core Web Vitals and important ERP interaction times.

Important ERP timings to track:

- Login to dashboard ready.
- Open sales invoice form.
- Add product line.
- Product lookup search response.
- Save draft.
- Post invoice.
- Open report table.
- Apply report filter.
- Export report.

## 10. Observability And Privacy

Error monitoring is useful for reputation-conscious companies, but it must not violate customer trust.

Recommended:

- Add an `errorReporter` abstraction.
- In private ERP mode, allow local logging or disabled telemetry.
- In SaaS/product mode, allow Sentry or an approved private equivalent.
- Upload source maps only through secure CI when telemetry is enabled.
- CI and release handling must follow `docs/29-github-ci-cd-and-repository-governance.md`.
- Scrub tokens, passwords, money notes, party phone numbers, and personal details.
- Never send full invoices, ledgers, or report exports to external telemetry.

Rules:

- Observability is optional by configuration.
- The app must work without Sentry or any external telemetry.
- Error reports should include release, route, browser, and safe technical context.
- User feedback can be collected only with explicit user action.

## 11. Feature Flags And Module Toggles

The ERP already uses internal settings and module toggles.

Use internal toggles for:

- Tax on/off.
- Module visibility.
- Approval mode.
- Report builder.
- Visual analytics.
- Enterprise features.
- Experimental internal features.

Use external feature-flag services only if:

- The ERP is sold as SaaS.
- There is a product team managing staged rollouts.
- Data privacy and uptime requirements are documented.

Rule:

- Private ERP mode must not depend on LaunchDarkly, PostHog, or any external flag service.

## 12. Testing Stack

Use:

- Vitest for unit and component tests.
- React Testing Library for user-focused component behavior.
- MSW for API mocking.
- Playwright for critical browser workflows.
- axe-core for automated accessibility checks.

Required frontend test categories:

- Auth guard.
- Permission guard.
- Invoice entry.
- Product lookup.
- Party lookup.
- Report filters.
- Report visual filters.
- Table preferences.
- Theme and density settings.
- Keyboard navigation.
- Print/export state.
- Error and empty states.
- Accessibility checks for dialogs, forms, tabs, and reports.

## 13. Frontend File Additions

Add these planned folders and files:

```text
frontend/src/router/
|-- router.jsx
|-- routes.jsx
|-- routeGuards.jsx
`-- lazyRoutes.jsx

frontend/src/components/primitives/
|-- RadixDialog.jsx
|-- RadixDropdown.jsx
|-- RadixPopover.jsx
|-- RadixSelect.jsx
|-- RadixTabs.jsx
`-- RadixTooltip.jsx

frontend/src/components/table/
|-- DataTable.jsx
|-- VirtualTable.jsx
|-- TableToolbar.jsx
|-- ColumnVisibilityMenu.jsx
|-- ColumnOrderMenu.jsx
`-- tablePreferences.js

frontend/src/components/command/
`-- CommandMenu.jsx

frontend/src/observability/
|-- errorReporter.js
|-- performanceMarks.js
`-- privacyScrubber.js

frontend/src/test/
|-- setup.js
|-- testUtils.jsx
|-- msw/
|   |-- handlers.js
|   |-- server.js
|   `-- browser.js
`-- accessibility/
    `-- axe.js
```

## 14. Release Mapping

R1:

- React Router.
- Radix wrappers for modal, tabs, tooltip, dropdown, select, checkbox, switch, and popover.
- TanStack Query.
- TanStack Table for report and list tables.
- TanStack Virtual only where lists are actually large.
- Motion wrappers.
- Recharts.
- Vitest, MSW, Playwright, axe-core.
- User preferences for density, theme, report filters, and table columns.

R2:

- More table personalization.
- Command menu.
- Dashboard widget preferences.
- Saved view presets.
- Better visual analytics personalization.

R3:

- Product telemetry mode if monetization/SaaS is enabled.
- Plan-aware UI messaging without blocking customer data export.

R4:

- dnd-kit for dashboard widgets, report block arrangement, and enterprise layout controls.
- More advanced permission-aware UI states.

R5:

- Frontend performance budgets.
- Error monitoring dashboards.
- Accessibility regression checks.

R6:

- Plugin UI surfaces.
- Advanced report builder.
- Approved custom visual blocks.

R7:

- Multi-company, branch, warehouse, tax-region, and currency-aware frontend context.

## 15. Acceptance Checklist

- The frontend stack is documented with reasons and alternatives.
- Motion is identified as `https://motion.dev/` and restricted to UI movement.
- CSS transitions are preferred for tiny hover/focus effects.
- React Router is documented for routing.
- Radix UI Primitives are documented for accessible unstyled behavior.
- TanStack Table and TanStack Virtual are documented for tables and large lists.
- Customer personalization is documented as settings or user preferences.
- External telemetry and feature flags are optional, not required for private ERP mode.
- Tests include Vitest, MSW, Playwright, and axe-core.
- Heavy libraries are lazy-loaded where practical.
- Customization does not bypass permissions.
- Customer data export remains available.

## 16. Production Experience Rules

The ERP should feel configurable and polished without becoming fragile.

Required rules:

- Keep the main daily workflows fast: login, product lookup, party lookup, invoice entry, purchase entry, stock check, payment entry, and report filtering.
- Let customers personalize theme, density, visible columns, saved filters, dashboard cards, and print settings without changing code.
- Store personalization as settings or user preferences, not hardcoded one-customer forks.
- Keep a safe default appearance for customers who never configure anything.
- Use feature flags only to show/hide planned features, not to bypass backend permission checks.
- Measure frontend performance before adding heavy libraries.
- Prefer library wrappers inside shared components so future replacements do not require page-by-page rewrites.
- Keep accessibility behavior inside shared components so customization does not break keyboard and screen-reader use.
- Any customer-facing analytics, telemetry, or error reporting must be optional and privacy-scrubbed.

## 17. Official References

- Motion: https://motion.dev/
- Motion for React: https://motion.dev/docs/react
- GSAP: https://gsap.com/docs/v3/
- React Spring: https://react-spring.dev/docs/getting-started
- AutoAnimate: https://auto-animate.formkit.com/
- React Router: https://reactrouter.com/home
- Radix UI Primitives: https://www.radix-ui.com/primitives/docs/overview/introduction
- TanStack Query: https://tanstack.com/query/latest/docs/framework/react/overview
- TanStack Table: https://tanstack.com/table/latest
- TanStack Virtual: https://tanstack.com/virtual/latest/docs/framework/react
- date-fns: https://datefns.com/
- dnd-kit: https://dndkit.com/
- Vitest: https://vitest.dev/
- MSW: https://mswjs.io/
- Playwright: https://playwright.dev/docs/intro
- axe-core: https://www.deque.com/axe/axe-core/
- Sentry React data collection: https://docs.sentry.io/platforms/javascript/guides/react/data-management/data-collected/
- Core Web Vitals: https://web.dev/articles/vitals
