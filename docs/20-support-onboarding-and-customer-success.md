# 20 - Support, Onboarding, and Customer Success

This document explains how the ERP should support real customers and protect reputation.

Support is part of the product. A reliable support experience increases trust and retention.

## 1. Customer Success Goals

The ERP should help customers:

- Set up correctly.
- Learn core workflows.
- Avoid mistakes.
- Recover from issues.
- Understand updates.
- Get support when needed.

## 2. Onboarding Flow

First-run setup:

1. Company profile
2. Fiscal year
3. Tax setting
4. Backup destination
5. Owner account
6. Roles and users
7. Products
8. Customers
9. Suppliers
10. Opening stock
11. Opening balances
12. First purchase
13. First sale
14. First report
15. Readiness check

Each step should be shown in an onboarding checklist.

R1 one-click onboarding:

- User can start from a shortcut or local setup command.
- Failed startup opens a readable health or readiness report.
- Backup destination is checked before production use.
- Restore, import, reconciliation, and destructive cleanup are not part of normal startup.

R2 to R7 onboarding:

- R2 adds appearance, density, print, module, and saved report setup.
- R3 adds license or subscription setup only when product mode is enabled.
- R4 adds approval, branch, warehouse, and enterprise role setup.
- R5 adds support contact, restore-test reminder, and incident readiness information.
- R6 adds integration, plugin, API, webhook, and PWA setup.
- R7 adds multi-company, currency, tax-region, branch, warehouse, and localization setup.

## 3. Demo and Training Mode

Training mode:

- Uses demo data.
- Shows sample customers, suppliers, products, invoices, and reports.
- Lets users practice without affecting real records.

Rules:

- Training/demo data must be clearly marked.
- Demo data must not mix with production records.

## 4. In-App Help

Help should be available inside the app:

- Page help drawer
- Field tooltips
- "What is this?" explanations
- Workflow checklist
- Common error explanations
- Links to docs

Beginner-friendly rule:

- Explain business meaning first, technical meaning second.

## 5. Support Ticket System

Future support module:

- Customer creates support ticket.
- Admin/support team assigns status.
- Ticket can link to module and record id.
- Attach screenshots.
- Track priority.
- Track response time.

Statuses:

- open
- in_progress
- waiting_for_customer
- resolved
- closed

## 6. Support Access and Impersonation

If support impersonation is added:

- Requires special permission.
- Requires reason.
- Writes audit log.
- Shows visible banner.
- Cannot access secrets.
- Can be disabled by customer.

Safer alternative:

- Support diagnostic package export with logs and configuration summary.

## 7. Knowledge Base

Knowledge base categories:

- Getting started
- Sales invoices
- Purchases
- Stock
- Party ledger
- Worker khata
- Accounts
- Reports
- Settings
- Backup and restore
- Troubleshooting

## 8. Changelog and Release Notes

Every release should include:

- New features
- Fixes
- Breaking changes
- Migration notes
- Known issues
- Required user action
- GitHub release tag or commit SHA.
- Backup/rollback notes for production releases.
- Security notes when permissions, auth, exports, uploads, dependencies, or infrastructure changed.

Users should be able to view release notes in the app.

Release source:

- GitHub releases and tags are the engineering source of truth.
- In-app release notes may summarize GitHub release notes for business users.
- Follow `docs/29-github-ci-cd-and-repository-governance.md` for release governance.

## 9. Customer Communication

Communication types:

- Maintenance notice
- Incident notice
- New version notice
- Security notice
- Backup failure notice for admins
- License renewal notice if monetized

## 10. Support Metrics

Track:

- Number of open tickets
- First response time
- Resolution time
- Reopened tickets
- Common issue categories
- Customer satisfaction later

## 11. Data Export Promise

Customers should not feel locked in.

Exportable data:

- Customers
- Suppliers
- Products
- Stock
- Invoices
- Purchases
- Ledgers
- Reports
- Audit logs where allowed

Even expired monetized licenses should allow admin data export.

## 12. Customer Success Acceptance Checklist

- Onboarding checklist is planned.
- Demo/training mode is planned.
- Help content structure is planned.
- Support ticket roadmap exists.
- Release notes process exists.
- GitHub release process exists.
- Data export promise is documented.
- Support access is audited if added.
- One-click setup and readiness reports are documented.
- Failed startup messages are understandable by non-technical users.

## 13. Production Support Handoff

Before go-live, support must know how to help without guessing.

Required handoff items:

- Customer setup summary.
- Admin users and support contact list.
- Enabled modules and disabled modules.
- Backup location and latest restore verification date.
- Known limits or postponed roadmap items.
- Common workflow guide for sales, purchases, stock, payments, reports, and backups.
- Troubleshooting guide for login, startup, database, queue, report export, and printer/export issues.
- Escalation path for data correctness, security, downtime, and failed backup issues.
- Plain-language release summary for the Handler and business owner.
