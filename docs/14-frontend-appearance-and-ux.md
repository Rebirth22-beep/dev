# 14 - Frontend Appearance and UX

This document tells the AI how the ERP should look and feel before it writes frontend code.

The ERP must not look like a marketing landing page. It must look like serious business software: fast, dense, clear, trustworthy, and comfortable for repeated daily use.

## 1. UX Goal

Al-Ghani ERP should support three usage styles through settings:

| Mode | Purpose | Default users |
| --- | --- | --- |
| Shop Mode | Fast billing and daily trading | Salesman, owner |
| Accounting Mode | Dense ledgers, reports, fiscal controls | Accountant |
| Enterprise Mode | Modules, approvals, audit, dashboards | Admin, managers |

The same app should adapt through layout density, module toggles, table settings, dashboard widgets, and permissions.

Existing app lessons:

- R1 screens must stay workflow-first and dense enough for daily shop use.
- R2 adds configurable density, themes, table preferences, and print appearance.
- R4 and later add enterprise context labels such as approval status, branch, warehouse, and role-sensitive visibility.

## 2. Visual Personality

The interface should feel:

- Trustworthy
- Practical
- Clean
- Fast
- Professional
- Calm
- Data-focused

Avoid:

- Decorative hero sections
- Marketing-style cards everywhere
- Oversized headings inside app screens
- One-color themes
- Emoji icons
- Excessive gradients
- Animated distractions

## 3. Layout System

Authenticated layout:

- Left sidebar for modules
- Topbar for search, date/fiscal year, notifications, user menu
- Main workspace for pages
- Optional right drawer for details, recent bills, help, or activity

Sidebar:

- Collapsible
- Icon plus label
- Groups: Dashboard, Trading, Parties, Stock, Accounts, Reports, Settings
- Hidden items based on permissions
- Active route clearly highlighted

Topbar:

- Global search
- Active fiscal year
- Quick create button
- Notification icon
- User menu
- Company switcher only when multi-company exists later

Main content:

- Page header
- Filter/action row
- Main table/form/report
- Pagination or summary footer

## 4. Density Modes

Density controls how compact the UI appears.

| Density | Use | Behavior |
| --- | --- | --- |
| Comfortable | New users, touch screens | Larger rows, more spacing |
| Compact | Default ERP mode | Balanced spacing and readability |
| Ultra Compact | Accounting and heavy data entry | Short rows, tighter controls |

Density must be a setting, not hardcoded per page.

## 5. Theme System

Supported themes:

- Light theme
- Dark theme
- High contrast theme later
- Company brand theme

Theme settings:

- Primary color
- Accent color
- Logo
- App name
- Invoice header logo
- Print footer text
- Table density
- Sidebar style

Rules:

- Store theme values as tokens.
- Do not hardcode colors inside page files.
- Ensure readable contrast.
- Follow WCAG 2.2 AA as the target.

## 6. Design Tokens

The UI must use tokens for:

- Colors
- Spacing
- Font sizes
- Font weights
- Border radius
- Shadows
- Z-index
- Motion duration
- Table row heights
- Sidebar widths

Library rule:

- Use Radix UI Primitives under custom components for accessible behavior.
- Use Tailwind and design tokens for final appearance.
- Use Motion from `https://motion.dev/` only through shared wrappers.
- Use CSS transitions for small hover/focus changes.

Token examples:

- `--color-primary`
- `--color-surface`
- `--color-border`
- `--space-2`
- `--radius-sm`
- `--table-row-height-compact`

## 7. Typography

Rules:

- Use simple readable fonts.
- Do not use negative letter spacing.
- Do not scale font size with viewport width.
- Use small headings inside app pages.
- Use tabular numbers for money, quantities, and reports where possible.

Recommended scale:

| Use | Size |
| --- | --- |
| Page title | 20-24px |
| Section title | 16-18px |
| Body text | 14px |
| Table text | 13-14px |
| Helper text | 12px |
| Badge text | 11-12px |

## 8. Color Rules

Use a balanced business palette:

- Neutral surfaces
- Blue or green primary actions
- Red only for destructive actions or losses
- Amber for warnings
- Green for success or profit
- Gray for inactive/draft

Do not let the app become only purple, only blue, only brown, or only beige.

## 9. Tables

Tables are the heart of the ERP.

Every data table should support:

- Search
- Filters
- Sort where useful
- Pagination
- Loading state
- Empty state
- Error state
- Row actions
- Column alignment
- Sticky header for long lists
- Export where useful

Table rules:

- Money columns align right.
- Quantity columns align right.
- Date columns use standard date format.
- Status columns use `StatusBadge`.
- Actions use icons with tooltips.
- No table should be rebuilt from scratch when `DataTable` can handle it.
- Complex tables use TanStack Table through shared wrappers.
- Large visible tables use TanStack Virtual where pagination alone is not enough.
- Column visibility, order, widths, density, and page size should be saved as user preferences where useful.

## 10. Forms

Form layout:

- Use two-column layout on desktop for master forms.
- Use one-column layout on mobile.
- Keep invoice line entry optimized for keyboard use.
- Group related fields.
- Show validation errors near fields.

Required form states:

- Dirty state
- Saving state
- Saved state
- Validation error state
- Server error state
- Unsaved changes warning

## 11. Invoice Entry UX

Sales and purchase forms must be fast.

Required UX:

- Keyboard-friendly line entry
- Product search modal
- Party search input
- Recent bills drawer
- Totals always visible near bottom
- Draft autosave or draft restore plan
- Post confirmation
- Print after posting

Avoid:

- Too many full-page reloads
- Hidden totals
- Product selection that requires many clicks
- Editing posted invoices directly

## 12. Dashboard UX

Dashboard should be configurable:

- KPI cards
- Sales chart
- Purchase chart
- Receivable/payable chart
- Stock risk chart
- Stock alerts
- Recent bills
- Receivables/payables
- Worker summary
- Cash flow summary

Users should see different widgets by role.

Customer agency rules:

- Admins can configure default dashboard widgets.
- Users can personalize allowed widgets without seeing unauthorized data.
- Dashboard customization must not bypass backend permissions.

## 13. Reports UX

Reports must be calm and printable.

For chart-heavy report aids, follow `docs/27-visual-analytics-and-reporting.md`.

Report screens need:

- Filters at top
- Summary totals
- Table rows
- Print button
- PDF export
- Excel export
- Clear date range
- Fiscal year context
- Permission-aware report visibility
- Background export status for large reports
- Backend-owned totals displayed as source-of-truth values
- Optional visual aids such as trend charts, comparison charts, aging charts, and KPI cards

Chart rules:

- Charts must support loading, empty, error, no-data, and permission states.
- Charts must use the same filters as the table report.
- Charts must not replace table reports or exports.
- Financial charts require financial report permission.
- Motion may help chart cards appear, but numbers must remain stable and readable.

## 14. Settings UX

Settings should use tabs:

- Company
- Users
- Roles
- Fiscal year
- Tax
- Modules
- Appearance
- Backup

Admin settings must explain risk in simple language before destructive actions.

## 15. Accessibility UX

Target: WCAG 2.2 AA.

Rules:

- All controls have labels.
- Keyboard navigation works.
- Focus is visible and not hidden.
- Buttons have clear accessible names.
- Color is not the only way to show status.
- Errors explain what went wrong and how to fix it.
- Authentication should not require puzzles or memory-heavy tasks.

## 16. Mobile and Responsive Behavior

Desktop is primary for ERP work.

Mobile must support:

- Dashboard view
- Basic lookup
- Report viewing
- Simple approval later
- Emergency stock/customer lookup

Mobile does not need to be the fastest invoice-entry experience in the first production release.

## 17. Appearance Acceptance Checklist

Before frontend implementation is accepted:

- Theme tokens exist.
- Light theme works.
- Dark theme has a plan or implementation.
- Sidebar and topbar are consistent.
- Tables use shared components.
- Forms use shared field components.
- Money and quantities align correctly.
- Loading, empty, error, and permission states exist.
- Keyboard invoice entry is planned.
- Print layouts are readable.
- Accessibility checks are included.

## 18. Production Appearance Rules

The ERP must look professional for reputation-conscious customers while staying efficient for daily staff.

- Daily work screens should be dense, calm, and fast, not marketing-style.
- Important business numbers must be readable at a glance.
- Warnings, errors, and destructive actions must be visually clear without being dramatic.
- Customer branding must use safe theme tokens and must not break contrast.
- Empty states should help users continue work, not advertise features.
- Loading states should keep layout stable.
- Print and PDF layouts should look official enough to send to customers and auditors.
- Appearance changes must be checked on common laptop, desktop, and mobile widths.
- Handler summaries should describe appearance changes by user impact, such as "reports are easier to scan" or "settings warnings are clearer."
