# 19 - Reliability, SRE, and Incident Response

This document explains how the ERP should remain reliable after launch.

For a reputation-conscious company, reliability is part of the product. Customers trust software that works, recovers, and communicates clearly when something fails.

## 1. Reliability Goals

The ERP should protect:

- Business continuity
- Data integrity
- Stock accuracy
- Ledger accuracy
- Customer confidence
- Recovery after failure

## 2. Service Level Concepts

Use Google SRE concepts:

- SLI: service level indicator, a measured signal.
- SLO: service level objective, a target for that signal.
- SLA: customer agreement with consequences, only needed when selling enterprise contracts.

R1 should define SLIs and SLOs internally. SLA comes later for enterprise customers.

## 3. Suggested SLIs

| SLI | Meaning |
| --- | --- |
| Availability | Percent of successful app/API access |
| API latency | How fast API requests respond |
| Error rate | Percent of failed API requests |
| Job success rate | Queue jobs completed successfully |
| Backup success rate | Scheduled backups completed |
| Restore test success | Backup can actually restore |
| Login success rate | Auth system works |
| Report export success | Exports finish correctly |

## 4. Suggested SLOs

Initial internal targets:

- App availability: 99.5 percent monthly
- API p95 response time: under 800 ms for normal pages
- Critical posting request p95: under 1500 ms
- Queue job success: 99 percent daily
- Backup success: 100 percent daily
- Restore test: at least monthly before enterprise use

These can become stricter after production data is available.

## 5. Monitoring Plan

Monitor:

- App health endpoint
- API errors
- Laravel logs
- Queue failures
- Scheduler status
- PostgreSQL disk usage
- Redis memory
- Nginx errors
- CPU and memory
- Backup success
- SSL certificate expiry
- One-click startup result
- Readiness report status
- Restore-test age
- GitHub Actions CI status
- GitHub deployment status
- Failed deployment rate

## 6. Alerts

Create alerts for:

- App down
- API error spike
- Queue failures
- Backup failed
- Disk almost full
- Database connection failure
- Redis connection failure
- SSL expiry soon
- High memory or CPU
- Startup health check failed
- Restore test is overdue

Rules:

- Alerts should be actionable.
- Avoid noisy alerts.
- Every alert should link to a runbook later.

## 7. Incident Severity Levels

| Severity | Meaning | Example |
| --- | --- | --- |
| SEV-1 | Business stopped or data risk | App down, database unavailable |
| SEV-2 | Major feature broken | Posting invoices fails |
| SEV-3 | Partial issue | Report export failing |
| SEV-4 | Minor issue | UI display bug |

## 8. Incident Response Process

Process:

```text
Detect -> assess severity -> assign owner -> communicate -> mitigate -> resolve -> verify -> postmortem
```

Roles:

- Incident commander
- Technical lead
- Communications owner
- Support owner

Small team version:

- One person can hold multiple roles, but the checklist stays the same.

## 9. Runbooks

Required runbooks:

- App is down
- Database is down
- Redis is down
- Queue jobs failing
- Backup failed
- Disk full
- Login not working
- Invoice posting failing
- Restore from backup
- Roll back deployment

Runbook format:

- Symptoms
- Impact
- First checks
- Recovery steps
- Escalation
- Verification

## 10. Postmortems

Postmortem is a learning document after an incident.

Include:

- Incident summary
- Customer impact
- Timeline
- Root causes
- What worked
- What did not work
- Action items
- Owners
- Due dates

Use blameless language. Focus on system improvement, not personal blame.

## 11. Change and Release Safety

Safe release rules:

- Tests pass before deploy.
- Database migration reviewed.
- Backup before risky migration.
- Smoke check after deploy.
- Rollback plan exists.
- Release notes written.
- GitHub pull request is approved before merge.
- Required status checks pass before merge.
- Production deployment uses GitHub environment approval where available.
- Release tag or deployment SHA is recorded.

DORA-inspired delivery metrics:

- Deployment frequency
- Change lead time
- Failed deployment recovery time
- Change failure rate
- Deployment rework rate

## 12. Data Recovery Plan

Recovery targets:

- RPO: maximum acceptable data loss.
- RTO: maximum acceptable recovery time.

Suggested initial targets:

- RPO: 24 hours for daily backup, better after continuous backups.
- RTO: 4 hours for standard VPS recovery.

Enterprise targets can be stricter.

## 13. Reliability Acceptance Checklist

- Health endpoint exists.
- Readiness report exists for local and production checks.
- One-click startup logs are readable.
- Queue monitoring exists.
- Backup logs exist.
- Restore procedure is documented.
- Restore verification checks row counts or checksums where practical.
- Incident severity levels are documented.
- Runbooks are planned.
- Release rollback steps are documented.
- GitHub governance follows `docs/29-github-ci-cd-and-repository-governance.md`.
- Failed CI or deployment workflows create actionable evidence.
- SLOs are defined.

R1 to R7 reliability growth:

- R1: health endpoint, one-click startup logs, backup check, restore instructions.
- R2: setup and configuration checks for themes, modules, print, and saved reports.
- R3: license and billing status checks if monetization is enabled.
- R4: approval, branch, warehouse, and permission readiness checks.
- R5: formal readiness evidence, restore-test reminders, certificate expiry checks, failed-job visibility, and incident contacts.
- R6: plugin, webhook, public API, and PWA readiness checks.
- R7: company, currency, tax-region, branch, warehouse, and localization readiness checks.

## 14. Production Recovery Drill Plan

Recovery must be practiced before customers depend on the system.

Required drills:

- Restore latest backup into a safe test environment.
- Verify owner login after restore.
- Verify company settings, fiscal year, products, parties, invoices, purchases, stock movements, journals, and reports after restore.
- Verify uploaded files or document attachments where enabled.
- Verify queue and scheduler restart after deployment.
- Verify rollback to previous app version without data loss for a no-migration release.
- Verify support can read health/readiness output without server access.
- Record drill date, result, issues found, owner, and next action.

Production release is blocked when backup exists but restore has never been verified.
