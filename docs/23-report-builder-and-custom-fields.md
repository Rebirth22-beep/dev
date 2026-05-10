# 23 - Report Builder and Custom Fields

This document explains future configurable reporting and custom-field capability.

The goal is to let businesses customize information without changing core code.

For visual graphs, statistics, KPI cards, and analytics pages, also read `docs/27-visual-analytics-and-reporting.md`.

## 1. Report Builder Goal

The report builder should allow users to:

- Choose report type.
- Choose filters.
- Choose columns.
- Choose grouping.
- Choose sorting.
- Choose approved visual blocks later.
- Save report views.
- Export reports.
- Print reports.

It must never bypass permissions.

Existing app lesson:

- R1 reports are not just future report-builder output. They are daily ERP workflows with a catalog, filters, backend totals, summary cards, tables, print, PDF export, CSV or Excel export, and tests.
- The report builder starts only after those core reports are stable.

## 2. Report Builder Phases

Phase 1:

- Saved filters
- Saved columns
- Saved sort
- Favorite reports

Phase 2:

- Grouping
- Subtotals
- Scheduled reports
- Email reports

Phase 3:

- Cross-module reports
- Custom calculated fields
- BI dashboards
- Approved chart blocks

Release mapping:

- R1: fixed core reports with stable ids, filters, print, and export.
- R2: saved filters, saved columns, report labels, and custom print headers.
- R3: optional plan-aware export limits if monetization is enabled.
- R4: approval, branch, warehouse, and audit review reports.
- R5: export history and reproducible report evidence.
- R6: report builder over approved datasets.
- R7: consolidated, multi-company, multi-currency, tax-region, branch, and warehouse reporting.

## 3. Standard Report Types

Reports:

- Sales report
- Purchase report
- Stock report
- Party report
- Worker report
- General ledger
- Trial balance
- Profit and loss
- Balance sheet
- Cash flow
- Audit log report

## 4. Saved Report Views

Saved report view fields:

- name
- report_type
- owner_user_id
- role_id optional
- filters JSON
- columns JSON
- sort JSON
- grouping JSON
- is_shared

Rules:

- Private views visible only to owner.
- Shared views visible by role/permission.
- Admin can manage shared views.

## 5. Report Permissions

Permissions:

- `reports.view`
- `reports.export`
- `reports.visuals`
- `reports.financial`
- `reports.customize`
- `reports.share`
- `reports.schedule`

Rules:

- Salesman cannot access financial reports by default.
- Report builder must filter available fields by permission.
- Export requires export permission.

## 6. Custom Fields Goal

Custom fields allow customers to add extra data to records.

Examples:

- Customer area
- Product shelf location
- Supplier contact person
- Invoice delivery note
- Worker ID number

## 7. Custom Field Supported Modules

Initial modules:

- Customers
- Suppliers
- Products
- Sales invoices
- Purchase entries
- Workers

Future modules:

- Partners
- Stock adjustments
- Reports

## 8. Custom Field Types

Supported types:

- Text
- Number
- Money
- Date
- Select
- Boolean
- Long text

Field metadata:

- module
- label
- key
- type
- required
- options
- default_value
- help_text
- visible_to_roles
- editable_by_roles

## 9. Custom Field Storage Options

Recommended approach:

- `custom_fields` table stores field definitions.
- `custom_field_values` table stores values by record.

Why:

- Safer than changing core tables for every customer.
- Easier to add fields without migrations.
- Can be permission controlled.

## 10. Custom Field Rules

- Do not replace core fields with custom fields.
- Custom fields must validate by type.
- Required custom fields are enforced on backend.
- Custom fields must appear in exports when selected.
- Custom fields must be included in audit logs when changed.

## 11. UI For Custom Fields

Settings UI:

- Choose module.
- Add field.
- Set type.
- Set label.
- Set required yes/no.
- Set options if select.
- Set role visibility.
- Reorder fields.

Record forms:

- Render custom fields in a separate section.
- Use shared form components.
- Show validation errors.

## 12. Report Builder Acceptance Checklist

- Saved report views are documented.
- Report permissions are defined.
- Custom field metadata is defined.
- Custom fields do not replace core schema.
- Backend validates custom field values.
- Exports include selected custom fields.
- Audit logs include custom field changes.

## 13. Production Report Builder Safety

The report builder must be powerful without letting users create unsafe database access.

Required rules:

- Report builder datasets must be allow-listed by developers.
- Users choose approved fields, filters, groupings, and chart blocks; they do not write SQL.
- Every saved report has an owner, permission scope, filter definition, column definition, and export rule.
- Financial datasets require financial report permissions.
- Custom fields can appear only when their module and role visibility allow it.
- Large saved reports must use pagination or queued export.
- Saved report exports must record filters, user, time, format, and status.
- Changes to saved reports must be audited.
- Report builder charts must follow `docs/27-visual-analytics-and-reporting.md`.
- Handler summaries must explain new report-builder abilities in business terms.
