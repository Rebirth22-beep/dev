# 17 - Monetization and Licensing

This document explains how the ERP can become monetized software.

The business can choose one of two product models:

- Private ERP for one company
- Monetized ERP product sold to multiple customers

The code should be planned so monetization can be added without rewriting the ERP.

## 1. Monetization Goals

The ERP should support:

- Free trial
- Paid plans
- License activation
- Subscription renewal
- Add-on modules
- Per-user pricing
- Per-branch pricing later
- Enterprise contract pricing
- Usage limits where useful

## 2. Product Packaging

Recommended plans:

| Plan | Target customer | Key limits |
| --- | --- | --- |
| Starter | Small local shop | Few users, one company, core trading |
| Growth | Growing trader | More users, reports, imports, exports |
| Professional | Established business | Advanced accounting, audit, backups, customization |
| Enterprise | Larger organization | Approvals, branches, warehouses, BI, SLA, support |

Each plan is a configuration bundle, not a separate codebase.

## 3. License Model

License types:

- Offline local license
- Online subscription license
- Enterprise contract license

License data:

- Customer name
- Plan
- Start date
- Expiry date
- Allowed users
- Allowed modules
- Allowed companies/branches later
- Support level
- License status

License statuses:

- trial
- active
- grace_period
- expired
- suspended
- cancelled

## 4. SaaS Billing Model

If using online SaaS billing, support:

- Monthly subscription
- Annual subscription
- Per-seat pricing
- Add-on modules
- Usage-based billing later
- Billing portal
- Invoice history
- Payment failure reminders

Stripe reference:

- Stripe supports flat-rate, per-seat, tiered, and usage-based subscription pricing.
- Usage-based billing is useful if charging by branches, invoices, storage, API calls, or reports later.

## 5. On-Premise Billing Model

For local/offline deployment:

- License key activation
- Annual renewal
- Manual invoice
- Support contract
- Optional update package

Rules:

- Expired license should not destroy data.
- Expired license can block new postings after grace period.
- Admin must always be able to export data.

## 6. Tenant and Customer Model

If the ERP becomes SaaS:

- Each customer is a tenant.
- Tenant data must be isolated.
- Tenant plan controls modules and limits.
- Super admin can manage tenants.

Tenant strategy options:

| Option | Use |
| --- | --- |
| Single database with tenant_id | Easier to operate, needs strict tenant filtering |
| Database per tenant | Stronger isolation, more operational complexity |

Recommended first SaaS strategy:

- Single database with tenant isolation only if the team is ready to enforce and test it carefully.
- For one-company private ERP, no tenant layer is needed.

## 7. Plan Enforcement

Enforce plan limits in backend services, not only frontend.

Examples:

- Maximum active users
- Enabled modules
- Maximum branches later
- Maximum warehouses later
- Export access
- Advanced report access
- Custom field access
- Approval workflow access

Frontend:

- Hide unavailable features.
- Show upgrade prompts if monetized product mode is enabled.

Backend:

- Block unavailable actions.
- Return clear plan-limit errors.

## 8. Monetization Admin Screens

Future pages:

- Plan management
- License status
- Billing history
- Payment method
- Subscription invoices
- Usage dashboard
- Upgrade/downgrade plan
- Support level display

Private ERP mode:

- Hide monetization pages unless enabled.

## 9. Revenue Accounting

If monetized:

- Subscription invoices are separate from the customer's internal ERP sales invoices unless intentionally integrated.
- Revenue recognition can be planned later for SaaS operator accounting.
- Keep product billing data separate from business ERP data.

## 10. Trial and Onboarding

Trial rules:

- Trial has expiry date.
- Trial includes demo data option.
- Trial can be converted to paid.
- Trial expiry should warn before blocking.

Onboarding:

- Company setup
- Fiscal year setup
- Opening balances
- Products import
- Customers import
- Suppliers import
- First purchase
- First sale

## 11. Monetization Acceptance Checklist

- Monetization can be disabled for private ERP.
- Plan and license model is documented.
- Backend can enforce module access later.
- Data export is preserved even after expiry.
- Billing data is separated from ERP operational data.
- Trial and grace period behavior is documented.

## 12. Production Monetization Trust Rules

Monetization must never damage customer trust or trap customer records.

Required rules:

- Private ERP mode must work with all monetization disabled.
- License failure must not corrupt data or block backup/export of customer records.
- Plan enforcement must be clear, polite, and reversible when payment or license status is fixed.
- Backend remains the authority for plan limits.
- Billing/subscription data must be separated from the customer's ERP sales, purchases, ledgers, and stock records.
- Trial expiry must warn before blocking non-essential premium features.
- Critical data access, legal records, and backups must remain available according to the customer agreement.
- Support staff access to licensing data must be audited.
- Pricing, edition, and feature-gate changes require release notes and Handler explanation.
