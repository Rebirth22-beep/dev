# 18 - Corporate Trust, Security, and Compliance

This document explains how the ERP should earn trust from reputation-conscious businesses.

Security is not only code. It includes governance, process, evidence, monitoring, backups, support, and incident response.

## 1. Trust Goals

The ERP should prove:

- Data is protected.
- Actions are auditable.
- Permissions are enforced.
- Backups exist and can restore.
- Incidents are handled professionally.
- Releases are controlled.
- Code changes are reviewed, tested, scanned, and released through GitHub governance.
- Sensitive data is handled carefully.

## 2. Framework References

Use these frameworks as planning references:

- NIST Cybersecurity Framework 2.0 for cybersecurity governance and risk management.
- OWASP ASVS for application security requirements.
- OWASP SAMM for secure software lifecycle maturity.
- CIS Controls Implementation Groups for prioritized cyber hygiene.
- NIST Privacy Framework for privacy risk management.
- SOC 2 Trust Services Criteria as a future trust-readiness model.

These are references for planning. Compliance claims should only be made after proper assessment or audit.

## 3. Security Governance

Governance means deciding who owns security and how decisions are made.

Plan:

- Security owner
- Data owner
- Backup owner
- Incident owner
- Release owner
- Access review owner

Required records:

- Risk register
- Security decisions
- Access review logs
- Backup logs
- Incident reports
- Change history

## 4. Identity and Access

Controls:

- Strong password policy
- Optional two-factor authentication later
- Role-based access control
- Permission-based policies
- Login rate limiting
- Token revocation
- Session timeout settings
- Admin access audit logs

Rules:

- Shared admin accounts are not allowed.
- Every user must have their own account.
- Deactivated users cannot log in.

## 5. Application Security

Required controls:

- Server-side validation
- Output encoding
- CSRF protection where applicable
- XSS prevention
- SQL injection prevention through Eloquent/query bindings
- File upload validation
- Secure error handling
- Dependency scanning
- Secrets outside Git
- Secure headers through Nginx/Laravel

Security testing:

- Authentication tests
- Authorization tests
- Input validation tests
- File upload tests
- Rate-limit tests
- Dependency audit

## 6. Data Security

Protect:

- Customer data
- Supplier data
- Worker data
- User data
- Financial data
- Audit logs
- Backups

Controls:

- Least privilege database users
- Encrypted transport using HTTPS
- Backup access restrictions
- Sensitive fields protected in logs
- Export permissions
- Audit logs for exports

## 7. Privacy Principles

Privacy rules:

- Collect only needed personal data.
- Explain why data is collected where relevant.
- Keep data accurate.
- Allow correction through authorized users.
- Protect exports.
- Avoid logging passwords, tokens, or sensitive secrets.

## 8. Audit Evidence

For a reputation-conscious product, the system should create evidence:

- Login history
- User changes
- Role changes
- Settings changes
- Posting and cancellation logs
- Export logs
- Import logs
- Backup logs
- Failed job logs
- Incident records

## 9. Secure Development Lifecycle

Development process:

- Code review before merge
- Automated tests
- Security checks
- Dependency updates
- Migration review
- Release notes
- Rollback plan
- Production smoke checks
- GitHub branch protection, required checks, PR templates, CODEOWNERS, Dependabot, CodeQL, dependency review, and deployment environments where available

OWASP SAMM idea:

- Improve security maturity in iterations.
- Start with essential practices.
- Add deeper verification and governance over time.

## 10. Compliance Readiness

Future compliance readiness areas:

- SOC 2 Security
- SOC 2 Availability
- SOC 2 Confidentiality
- SOC 2 Processing Integrity for financial workflows
- Privacy controls where required by customer market

Do not claim SOC 2, ISO, PCI, or GDPR compliance unless formally assessed.

## 11. GitHub Security Controls

Follow `docs/29-github-ci-cd-and-repository-governance.md` for repository security.

Required controls:

- Protected `main` and `staging` branches.
- Pull requests before merge.
- Required CI checks.
- Code scanning where available.
- Dependabot alerts and security updates.
- Dependency review where available.
- Secret scanning where available.
- Least-privilege GitHub Actions permissions.
- GitHub environments for staging and production secrets.
- Production deployment approval where available.
- No secrets, `.env` files, backups, database dumps, customer exports, or private keys in Git.

Acceptance:

- Security-sensitive changes include PR security notes.
- Workflow files do not print secrets.
- Artifacts are scrubbed before upload.
- Production secrets are only available to production deployment jobs after approval.

## 12. Payment Compliance Note

If card payments are added:

- Prefer hosted payment pages or payment provider billing portal.
- Do not store card numbers in the ERP.
- Keep PCI scope low.

## 13. Security Acceptance Checklist

- Permissions are enforced on backend.
- Sensitive actions write audit logs.
- Secrets are not in Git.
- GitHub branch protection and required checks are configured before production.
- Backups are protected.
- Exports require permission.
- Failed login rate limits exist.
- Production debug mode is off.
- Security test cases exist.
- Incident response docs exist.

## 14. Production Trust Evidence Checklist

A corporate customer should be able to ask "how do I know this is safe?" and receive evidence.

Required evidence:

- Current permission matrix.
- Latest release notes.
- Latest successful backup check.
- Latest restore verification result.
- Latest production smoke check.
- Latest dependency/security scan summary where available.
- List of active admins and support users.
- Audit log coverage for key workflows.
- Data export procedure.
- Incident contact and escalation path.
- Statement of what compliance claims are not being made.

The Handler should receive trust evidence in plain language before major customer demonstrations, go-live, or renewal conversations.
