# 22 - Design System and Theme Tokens

This document defines the reusable visual system for the ERP.

Design tokens prevent hardcoded styling and allow the app to be customized for different businesses.

## 1. Design System Goals

- Consistent UI
- Beginner-readable frontend code
- Easy theming
- Light/dark support
- Brand customization
- Accessibility
- Faster implementation
- Less duplicate CSS
- Customer-controlled preferences without visual chaos

## 2. Token Categories

Use tokens for:

- Color
- Typography
- Spacing
- Radius
- Shadow
- Border
- Motion
- Chart colors
- Z-index
- Layout size
- Table density

## 3. Color Tokens

Base tokens:

- `--color-white`
- `--color-black`
- `--color-gray-50`
- `--color-gray-100`
- `--color-gray-200`
- `--color-gray-500`
- `--color-gray-700`
- `--color-gray-900`

Semantic tokens:

- `--color-background`
- `--color-surface`
- `--color-surface-muted`
- `--color-border`
- `--color-text`
- `--color-text-muted`
- `--color-primary`
- `--color-primary-hover`
- `--color-success`
- `--color-warning`
- `--color-danger`
- `--color-info`

## 4. Status Colors

Status tokens:

- `--status-draft-bg`
- `--status-draft-text`
- `--status-posted-bg`
- `--status-posted-text`
- `--status-cancelled-bg`
- `--status-cancelled-text`
- `--status-overdue-bg`
- `--status-overdue-text`

Rules:

- Status must not rely on color alone.
- Status label text must be visible.

## 5. Typography Tokens

Tokens:

- `--font-sans`
- `--font-mono`
- `--text-xs`
- `--text-sm`
- `--text-base`
- `--text-lg`
- `--text-xl`
- `--font-normal`
- `--font-medium`
- `--font-semibold`
- `--line-tight`
- `--line-normal`

Rules:

- Table numbers can use tabular numeric styling.
- Large hero type is not used inside ERP screens.

## 6. Spacing Tokens

Use a simple spacing scale:

- `--space-0`
- `--space-1`
- `--space-2`
- `--space-3`
- `--space-4`
- `--space-5`
- `--space-6`
- `--space-8`
- `--space-10`
- `--space-12`

Rules:

- Use tokens or Tailwind variables consistently.
- Avoid one-off pixel values inside pages.

## 7. Radius Tokens

Tokens:

- `--radius-xs`
- `--radius-sm`
- `--radius-md`
- `--radius-lg`
- `--radius-full`

ERP default:

- Cards and controls should use restrained radius.
- Avoid overly rounded business UI.

## 8. Shadow Tokens

Tokens:

- `--shadow-none`
- `--shadow-sm`
- `--shadow-md`
- `--shadow-lg`

Rules:

- Use shadows sparingly.
- Prefer borders and surface contrast for dense ERP screens.

## 9. Layout Tokens

Tokens:

- `--sidebar-width`
- `--sidebar-collapsed-width`
- `--topbar-height`
- `--content-max-width`
- `--drawer-width`

## 10. Table Density Tokens

Comfortable:

- row height 48px

Compact:

- row height 40px

Ultra compact:

- row height 32px

Tokens:

- `--table-row-height`
- `--table-cell-padding-x`
- `--table-cell-padding-y`

## 11. Motion Tokens

Tokens:

- `--motion-fast`
- `--motion-normal`
- `--motion-slow`
- `--ease-standard`

Rules:

- Motion should help orientation.
- Motion must not slow down data entry.
- Respect reduced-motion preference.
- Motion must not appear in print or PDF output.
- Financial values should not animate in a way that makes them hard to read.

## 12. Chart Tokens

Tokens:

- `--chart-sales`
- `--chart-purchases`
- `--chart-receivable`
- `--chart-payable`
- `--chart-stock`
- `--chart-cash`
- `--chart-bank`
- `--chart-expense`
- `--chart-warning`
- `--chart-danger`

Rules:

- Chart colors must come from tokens.
- Do not rely on color alone; use labels, legends, and tooltips.
- Charts must remain readable in light theme and planned dark theme.
- Printed charts must remain understandable in grayscale where possible.
- Use shared chart components from `frontend/src/components/charts`.

## 13. Component Inventory

Core components:

- Button
- Input
- Select
- Checkbox
- Toggle
- DatePicker
- MoneyInput
- Modal
- Drawer
- Tabs
- DataTable
- FilterBar
- StatusBadge
- Tooltip
- ConfirmDialog
- EmptyState
- ErrorState
- PageHeader
- AppShell
- ChartCard
- KpiStatCard
- TrendLineChart
- ComparisonBarChart
- AgingBucketChart

Primitive wrapper rule:

- Radix UI Primitives may be used under project components for dialog, dropdown, popover, select, tabs, tooltip, checkbox, switch, and radio behavior.
- Pages must use project components, not raw Radix imports.
- This keeps accessibility behavior strong while preserving customer theming and ERP-specific styling.

## 14. Theme Storage

Settings:

- `appearance.primary_color`
- `appearance.accent_color`
- `appearance.theme_mode`
- `appearance.density`
- `appearance.logo_path`
- `appearance.sidebar_mode`

Rules:

- Theme settings load after login.
- CSS variables apply at root.
- Fallback theme works without settings.
- User table preferences, report preferences, and dashboard preferences should be stored separately from global company theme settings.

## 15. Design System Acceptance Checklist

- Token file exists.
- Global CSS uses tokens.
- Tailwind config references tokens where useful.
- Components use tokens.
- Pages do not hardcode repeated style values.
- Light theme is complete.
- Dark theme is planned or complete.
- Density modes are supported.
- Chart tokens and chart components are defined before analytics screens are implemented.
- Radix primitive wrappers are used for accessible behavior without losing custom design control.

## 16. Production Design System Rules

The design system must protect consistency as the ERP grows.

- New pages must use existing tokens and shared components first.
- New colors require a named token and contrast check.
- New chart colors require a chart token and grayscale/label fallback.
- New component variants require a real use case, not one-page styling.
- Customer theme settings must map to safe tokens, not arbitrary CSS injection.
- Dense mode must stay readable and clickable on normal business laptops.
- Print layouts must not depend on interactive-only styles.
- Accessibility fixes belong in shared components where possible.
- Handler-facing summaries should describe visible design changes plainly, for example "the invoice screen now has clearer required fields."
