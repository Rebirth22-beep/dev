# 16 - Customization and Configuration

This document explains how the ERP becomes configurable for a local shop, growing business, or enterprise.

Customization must be controlled. The goal is flexibility without making the code messy.

## 1. Customization Principles

- Core business rules remain safe.
- Customization uses settings, metadata, and templates.
- Do not hardcode company-specific behavior inside pages or controllers.
- Every customization must have a default.
- Every customization that affects money, stock, tax, or permissions must be auditable.

## 2. Configuration Levels

| Level | Example | Stored in |
| --- | --- | --- |
| System config | Queue driver, DB, Redis | `.env`, config files |
| Company config | Name, logo, address | `settings` table |
| Module config | Enable tax, reports, approvals | `settings` table |
| User preference | Theme, density, sidebar collapsed, table columns, report filters, dashboard widgets | user profile/settings |
| Role config | Permissions | roles and permissions tables |
| Workflow config | Approval required above amount | workflow tables later |

## 3. Module Toggles

Module toggles allow features to be enabled/disabled:

- Sales
- Purchases
- Returns
- Customers
- Suppliers
- Worker khata
- Partners
- Stock adjustments
- Tax
- Reports
- Approvals later
- Attachments later
- Barcode later
- Multi-warehouse later

Rules:

- Disabled modules hide sidebar links.
- Disabled modules block backend routes or actions.
- Existing data remains safe if a module is disabled.

## 4. Appearance Customization

Admin can configure:

- Company logo
- Primary color
- Accent color
- Theme mode
- Table density
- Sidebar style
- Invoice print header
- Invoice print footer

Users can configure where allowed:

- Density preference
- Sidebar collapsed state
- Dashboard widgets
- Favorite reports
- Saved report filters
- Table columns
- Table column order
- Table page size

Implementation:

- Store appearance settings in `settings`.
- Store personal preferences separately from company settings.
- Load settings after login.
- Apply CSS variables at app root.
- Keep fallback default theme.
- Preferences must not expose modules, fields, reports, or actions the user does not have permission to access.

## 5. Print Template Customization

Supported templates:

- Simple invoice
- Detailed invoice
- Compact invoice
- Report print layout

Configurable fields:

- Logo
- Company name
- Address
- Phone
- Tax registration number if needed
- Footer message
- Signature line
- Terms text

Rules:

- Print templates must not break audit correctness.
- Totals and tax must come from backend data.

## 6. Custom Fields

Custom fields allow businesses to add extra information without changing code.

Possible modules:

- Customers
- Suppliers
- Products
- Sales invoices
- Purchase entries
- Workers

Field types:

- Text
- Number
- Date
- Select
- Boolean
- Money

Rules:

- Custom fields store metadata separately.
- Custom field values should not replace core columns.
- Custom fields must be exportable.
- Sensitive custom fields must have permission controls later.

## 7. Report Customization

Report customization:

- Save filter presets.
- Choose visible columns.
- Choose grouping.
- Choose sort order.
- Save favorite reports.
- Schedule reports later.

Rules:

- Custom reports must not bypass permissions.
- Report exports must match visible filters and columns.
- R2 saved filters and column presets must be safe defaults, not required setup.
- R5 export history should record the filter set used to generate the file.
- R6 report builder must use approved datasets, not arbitrary database access.

## 8. One-Click Setup Customization

First-run setup should collect only what is needed to make R1 usable:

- Owner account
- Company name
- Fiscal year start
- Currency label
- Tax mode
- Backup destination
- Local URL or HTTPS preference where supported

R2 setup can add:

- Theme
- Density
- Print header and footer defaults
- Module toggles
- Saved report defaults

Rules:

- Every setup choice needs a safe default.
- Setup must be resumable or safely repeatable.
- Setup must not run restore, import, reconciliation, or destructive cleanup.
- Advanced R3 to R7 choices stay hidden unless the related mode is enabled.

## 9. Dashboard Customization

Widgets:

- Sales KPI
- Purchase KPI
- Receivable KPI
- Payable KPI
- Stock alerts
- Recent bills
- Worker summary
- Cash flow
- Profit trend

Rules:

- Admin can define default dashboard per role.
- User can reorder widgets if allowed.
- Widgets must respect permissions.

## 10. Workflow Customization

Future workflow settings:

- Require approval above amount.
- Require approval for stock adjustments.
- Require reason for invoice cancellation.
- Lock posting after fiscal period close.
- Enable/disable negative stock if ever allowed.

R1 rule:

- Build service methods clearly so workflow checks can be inserted later.

## 11. Numbering Customization

Configurable numbering:

- Sale invoice number
- Purchase number
- Return number
- Journal entry number
- Stock adjustment number

Pattern examples:

- `SI-{YEAR}-{SEQ}`
- `PUR-{YEAR}-{SEQ}`
- `JV-{YEAR}-{SEQ}`

Rules:

- Numbers must be unique.
- Sequence generation must be transaction-safe.
- Manual override requires permission and audit log.

## 12. Localization and Language

Current rule:

- Code, docs, UI, reports, and labels are English only.

Future:

- Add localization only after core ERP is stable.
- Use translation files, not hardcoded page text.

## 13. Configuration Acceptance Checklist

- Settings have defaults.
- Settings are loaded after login.
- Frontend and backend both respect module toggles.
- Permission-sensitive settings require Admin.
- Settings changes create audit logs.
- Customization does not duplicate core logic.

## 14. Production Customization Safety

Customization must make the ERP flexible without creating one-off code for each customer.

Required rules:

- Customer-specific behavior should be stored as settings, feature flags, templates, or custom fields before considering custom code.
- Custom settings must have defaults, validation, permission checks, and audit logs.
- A setting cannot bypass backend authorization, money rules, stock rules, or audit logging.
- Print-template changes must not hide required legal or accounting fields unless explicitly allowed by configuration and permission.
- Custom fields must be typed and validated.
- Custom fields used in reports must come from approved datasets.
- Module toggles must hide incomplete features safely and must not break existing records.
- Configuration export/import should be planned so customer setups can be backed up and moved.
- Handler explanations must identify which settings changed and how they affect daily work.
