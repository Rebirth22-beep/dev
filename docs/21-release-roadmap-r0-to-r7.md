# 21 - Release Roadmap R0 to R7

This document defines the complete product roadmap. It does not mean early releases are throwaway. Each release is production-minded and builds toward a complete ERP product.

The roadmap uses `R` for release stage.

## R0 - Blueprint Release

Goal:

- Complete the planning package before code implementation.

Includes:

- Architecture plan
- Frontend appearance plan
- Backend blueprint
- Database blueprint
- API contracts
- Business logic rules
- Customization plan
- Monetization plan
- Trust/security plan
- Reliability plan
- Support plan
- Release roadmap
- Existing app lessons mapped to R1-R7
- Machine readiness and dependency bootstrap plan
- GitHub CI/CD and repository governance plan

Acceptance:

- AI can implement without inventing structure.
- User can review appearance and business rules before code.
- GitHub delivery rules are production-level before code starts.

## R1 - Production Core ERP

Goal:

- Build the complete local-shop ERP core.

Includes:

- Auth
- Users, roles, permissions
- Company settings
- Fiscal years
- Tax configuration
- Customers
- Suppliers
- Products
- Batches
- Stock movements
- Sales invoices
- Purchase entries
- Sales returns
- Purchase returns
- Stock alerts
- Stock adjustments
- Party ledgers
- Worker khata
- Basic partner ledger
- General ledger
- Trial balance
- Profit and loss
- Balance sheet
- Cash flow
- Reports
- Print/export
- Audit logs
- Backups
- Workflow-first dense frontend screens
- Keyboard-friendly product and party pickers
- Report catalog, filters, summaries, print, PDF, CSV or Excel export
- Dashboard and report visual aids from `docs/27-visual-analytics-and-reporting.md`
- Frontend optimization and customer-experience rules from `docs/28-frontend-stack-optimization-and-customer-experience.md`
- Backend service boundaries for posting, stock, ledger, reports, backups, restore, sequence, and audit
- Local one-click startup
- First-run setup wizard
- Machine readiness check
- Dependency bootstrap with approval before downloads
- Health and readiness report
- GitHub PR template, issue templates, CODEOWNERS, Dependabot, required CI checks, and protected branch plan

Acceptance:

- Real shop can run daily work.
- Stock and accounts remain correct.
- Reports print/export.
- Report visual aids match backend report filters and totals.
- Customer preferences work without bypassing permissions.
- Large frontend tables remain responsive.
- Admin can back up and restore.
- One-click startup opens the ERP only after health checks pass.
- Failed startup shows a readable readiness report.
- Missing system dependencies are listed before download or install.
- Pull requests and CI checks protect `main` and `staging`.

## R2 - Customizable Corporate ERP

Goal:

- Make the ERP configurable for different businesses.

Includes:

- Appearance settings
- Theme tokens
- Light/dark mode
- Density settings
- Custom print templates
- Module toggles
- Custom fields
- Saved report filters
- Saved report columns
- Dashboard widget customization
- Numbering templates
- Import templates
- One-click setup captures appearance, density, module, print, and report defaults

Acceptance:

- Different shops can configure the ERP without code changes.
- UI can match company branding.
- Reports and invoices can be customized safely.
- Customization has safe defaults and can be disabled per module.

## R3 - Monetized Product Layer

Goal:

- Add licensing or SaaS billing if the ERP is sold as software.

Includes:

- Plan definitions
- Trial mode
- License status
- Subscription billing integration
- Usage limits
- User limits
- Module limits
- Customer billing portal
- Renewal reminders
- Grace period
- Plan upgrade prompts
- Optional offline license activation for local installs
- Plan-aware report export limits if monetization is enabled

Acceptance:

- Monetization can be enabled or disabled.
- Private ERP mode remains available.
- Expired license never destroys data.
- Admin can export data.
- License checks never destroy or hide business data.

## R4 - Enterprise Controls

Goal:

- Add corporate control features.

Includes:

- Approval workflows
- High-value transaction approvals
- Stock adjustment approvals
- Attachments
- Barcode labels
- Advanced audit review
- Advanced role permissions
- Branch planning
- Warehouse planning
- Report permissions by role, branch, warehouse, and approval visibility
- Enterprise readiness checks

Acceptance:

- Larger organizations can control risk.
- Approvals are auditable.
- Attachments and barcode labels support operations.
- Approval workflows intercept posting before stock or ledger side effects.

## R5 - Reliability and Compliance Maturity

Goal:

- Make the ERP ready for reputation-conscious corporate operations.

Includes:

- SLO dashboard
- Incident runbooks
- Postmortem templates
- Security evidence collection
- Access review process
- Backup restore testing
- One-click readiness evidence
- Startup logs
- Restore-test age checks
- Certificate expiry checks
- Disaster recovery tests
- Vulnerability scanning
- GitHub Actions security hardening
- CodeQL or approved code scanning where available
- Dependabot security updates
- SOC 2 readiness mapping
- Privacy readiness mapping

Acceptance:

- Team can prove reliability and security practices.
- Incidents can be handled professionally.
- Customers can trust operations.
- Health and readiness checks are readable by support staff.

## R6 - Platform and Ecosystem

Goal:

- Turn the ERP into a platform.

Includes:

- Public API
- Webhooks
- Integration settings
- Mobile/PWA support
- Advanced BI
- Report builder
- Approved visual report blocks
- Plugin/module architecture
- AI assistant for reports and lookup later
- Installer and doctor scripts for local, Docker, and production modes

Acceptance:

- External tools can integrate.
- Business users can build more reports.
- Business users can add approved visual blocks without bypassing report permissions.
- Platform can expand without rewriting core.
- Plugins and report builder cannot bypass permissions.

## R7 - Global and Advanced ERP

Goal:

- Add advanced enterprise and regional capabilities.

Includes:

- Multi-company
- Multi-branch
- Multi-warehouse
- Multi-currency
- Advanced tax regions
- Bank reconciliation
- Payment vouchers
- Receipt vouchers
- Expense vouchers
- Partner profit sharing
- Advanced workflow automation
- Localization if approved
- Consolidated reporting
- Advanced setup validation for company, branch, warehouse, currency, and tax region

Acceptance:

- ERP can support larger, more complex businesses.
- Core architecture remains stable.

## Roadmap Rule

Do not skip foundational correctness.

Order of importance:

1. Data correctness
2. Security
3. Backup and recovery
4. Core workflows
5. Customization
6. Monetization
7. Enterprise expansion

## Release Acceptance Checklist

Every release must have:

- Scope
- Migration plan
- Test plan
- Rollback plan
- Documentation updates
- Release notes
- Smoke checks
- Known limitations
- GitHub release tag or deployment SHA
- Required status checks
- Deployment approval for production where available
- Security/dependency scan status where available
- Handler plain-language summary
- One-by-one production audit check when a release changes multiple layers

## Roadmap Expansion Rule

If future work needs R8 or later, create it only after defining:

- Customer value.
- Business risk.
- Data model impact.
- API impact.
- Frontend impact.
- Security and permission impact.
- Testing and deployment impact.
- Handler explanation.

Do not add roadmap stages as vague placeholders. Each stage must be buildable, testable, and supportable.
