# 29 - GitHub CI/CD and Repository Governance

This document defines the production-level GitHub, CI/CD, pull request, release, security, and repository governance plan for Al-Ghani ERP.

The goal is to make GitHub a controlled delivery system, not just a place to store code.

## 1. Core Rule

All production code must move through GitHub with reviewable changes, automated checks, protected branches, and traceable releases.

Rules:

- Do not commit directly to `main`.
- Do not deploy unreviewed code to production.
- Do not store secrets, `.env` files, backups, database dumps, logs, customer exports, or private keys in Git.
- Do not let CI mutate production data.
- Do not bypass failed tests unless a documented emergency process is used.
- AI agents must work on a branch, keep changes scoped, and report commands run.

## 2. Repository Settings

Repository setup:

- Default branch: `main`.
- Long-lived staging branch: `staging`.
- Pull requests required for `main` and `staging`.
- Issues enabled.
- Discussions optional.
- Wiki disabled unless intentionally used.
- Projects optional for product planning.
- Dependabot alerts enabled.
- Dependabot security updates enabled.
- Secret scanning enabled where plan/account supports it.
- Code scanning enabled where plan/account supports it.

Visibility:

- Private repository for private ERP development.
- Public repository only if sensitive business logic, customer data, and deployment details are removed.

## 3. Branch Strategy

Protected branches:

- `main`: production-ready code only.
- `staging`: release candidate and pre-production testing.

Working branches:

- `feature/<short-name>`
- `fix/<short-name>`
- `chore/<short-name>`
- `hotfix/<short-name>`
- `docs/<short-name>`

Rules:

- Branch names must be lowercase and readable.
- One branch should focus on one feature, fix, or documentation change.
- Keep pull requests small enough to review.
- Rebase or merge from `main` only when needed to resolve conflicts or update stale work.
- Never use `git reset --hard` or force push shared branches unless explicitly approved.

## 4. Commit Rules

Use Conventional Commits:

```text
feat: add sale invoice posting
fix: block financial report access for salesman
docs: add GitHub governance plan
test: cover stock adjustment service
chore: update CI cache keys
```

Rules:

- Commit messages must be in English.
- Each commit should be explainable.
- Do not mix unrelated features in one commit.
- Generated lockfile changes are allowed when dependency changes require them.
- Do not commit local-only files.

## 5. Pull Request Rules

Every PR must include:

- Summary.
- Scope.
- Screenshots or screen recordings for visible UI changes.
- Test commands run.
- Migration notes when database changes exist.
- Deployment notes when infrastructure changes exist.
- Security notes when auth, permissions, exports, files, or secrets are affected.
- Rollback notes for risky changes.

PR size guidance:

- Small: under 400 changed lines where practical.
- Medium: 400-1000 changed lines with clear sections.
- Large: only for scaffolding, generated framework setup, or unavoidable cross-cutting changes.

Review rules:

- At least one approval is required before merge.
- High-risk changes require Admin or technical owner approval.
- The author should not approve their own production deployment.
- Resolve all review comments or document why a comment is not applied.

Merge strategy:

- Squash merge is preferred for feature branches.
- Merge commits are allowed for release branches if history clarity is needed.
- Rebase merge is optional only when the team agrees.

## 6. Branch Protection Rules

`main` protection:

- Require pull request before merging.
- Require at least one approval.
- Require status checks to pass.
- Require branches to be up to date before merge when practical.
- Require conversation resolution.
- Restrict force pushes.
- Restrict branch deletion.
- Require signed commits later if the team can support it.

`staging` protection:

- Require pull request before merging.
- Require backend, frontend, build, and security checks.
- Allow faster approvals than `main`, but do not allow broken checks.

Required status checks:

- `backend-tests`
- `frontend-tests`
- `build`
- `docker-build`
- `codeql`
- `dependency-review` where available
- `smoke-local` or equivalent smoke job

## 7. GitHub Directory Plan

```text
.github/
|-- CODEOWNERS
|-- PULL_REQUEST_TEMPLATE.md
|-- dependabot.yml
|-- ISSUE_TEMPLATE/
|   |-- bug_report.yml
|   |-- feature_request.yml
|   |-- security_review.yml
|   `-- production_readiness.yml
|-- workflows/
|   |-- backend-tests.yml
|   |-- frontend-tests.yml
|   |-- build.yml
|   |-- docker-build.yml
|   |-- codeql.yml
|   |-- dependency-review.yml
|   |-- staging-deploy.yml
|   |-- production-deploy.yml
|   |-- release.yml
|   `-- scheduled-maintenance.yml
`-- pull_request_template/
    |-- standard.md
    |-- hotfix.md
    `-- docs-only.md
```

## 8. CODEOWNERS Plan

Planned ownership:

```text
* @project-admin
/backend/ @backend-owner
/frontend/ @frontend-owner
/docs/ @docs-owner
/docker/ @ops-owner
/.github/ @ops-owner
/scripts/ @ops-owner
```

Rules:

- CODEOWNERS must match real GitHub users or teams after the repository exists.
- Ownership should reflect review responsibility, not ego or status.
- Security-sensitive files require the most trusted owner.

## 9. Workflow Principles

All workflows must:

- Use least-privilege `permissions`.
- Pin major action versions at minimum.
- Avoid printing secrets.
- Avoid uploading sensitive artifacts.
- Cache dependencies safely.
- Fail fast for clear errors.
- Upload useful logs or test reports only when safe.
- Use path filters where practical to reduce wasted CI time.
- Use concurrency groups to cancel duplicate branch runs.

Recommended default permissions:

```yaml
permissions:
  contents: read
```

Deployment workflows may request only the extra permissions they need.

## 10. Backend CI

Workflow: `.github/workflows/backend-tests.yml`

Triggers:

- Pull request to `main` or `staging`.
- Push to `main` or `staging`.
- Manual dispatch.

Checks:

- Checkout.
- Setup PHP 8.4.
- Install Composer dependencies with cache.
- Copy test env.
- Validate environment.
- Run migrations on test database.
- Run seeders only if required for tests.
- Run `php artisan test`.
- Run static checks later if added.

Rules:

- Use PostgreSQL service container for database tests.
- Use Redis service container for queue/cache tests when needed.
- Never connect to production database.
- Never use production secrets.

## 11. Frontend CI

Workflow: `.github/workflows/frontend-tests.yml`

Triggers:

- Pull request to `main` or `staging`.
- Push to `main` or `staging`.
- Manual dispatch.

Checks:

- Checkout.
- Setup Node.
- Install with `npm ci`.
- Run lint.
- Run unit/component tests.
- Run accessibility tests where configured.
- Run `npm run build`.

Rules:

- Use lockfile-based installs.
- Do not use `npm install` in CI when lockfile exists.
- Build must fail on TypeScript or bundling errors once TypeScript is introduced.

## 12. Build And Docker CI

Workflow: `.github/workflows/build.yml`

Checks:

- Build backend image.
- Build frontend image or static assets image.
- Validate Docker Compose config.
- Run container startup smoke checks.

Workflow: `.github/workflows/docker-build.yml`

Checks:

- Build production Docker images.
- Tag images by commit SHA.
- Optionally push images only after approval or on release.

Rules:

- Do not publish images from untrusted pull requests.
- Do not include `.env`, backups, test databases, or logs inside images.

## 13. Security Workflows

Workflow: `.github/workflows/codeql.yml`

Purpose:

- Run CodeQL code scanning for supported languages.
- Upload results to GitHub code scanning.

Workflow: `.github/workflows/dependency-review.yml`

Purpose:

- Review dependency changes in pull requests where available.
- Block known vulnerable dependency updates when configured.

Dependabot:

- `.github/dependabot.yml` checks:
  - Composer dependencies under `/backend`.
  - npm dependencies under `/frontend`.
  - Docker dependencies under `/`.
  - GitHub Actions under `/`.

Rules:

- Dependabot PRs must still pass tests.
- Dependency updates should be grouped to reduce PR noise.
- Security updates should be prioritized over routine version updates.
- Major framework upgrades need a planned migration branch.

## 14. Secret Management

Use GitHub Secrets for:

- Deployment SSH key.
- VPS host.
- VPS username.
- Registry tokens.
- Sentry token if telemetry is enabled.

Use GitHub Variables for:

- Non-secret environment names.
- Non-secret URLs.
- Image names.
- Feature flags safe for public visibility.

Rules:

- Never store app `.env` contents directly in the repo.
- Never echo secrets in workflows.
- Use environment secrets for `staging` and `production`.
- Rotate deployment secrets after staff changes or suspected exposure.
- Production secrets require environment approval before access.

## 15. GitHub Environments

Create environments:

- `staging`
- `production`

Staging:

- Deploy from `staging` branch.
- Required checks must pass.
- Manual approval optional but recommended.

Production:

- Deploy from `main` or release tag only.
- Required reviewers enabled where plan supports it.
- Prevent self-review for deployment approval where plan supports it.
- Production secrets available only after environment approval.
- Smoke checks run after deploy.
- Rollback instructions available in the release notes or deployment runbook.

## 16. Deployment Workflows

Workflow: `.github/workflows/staging-deploy.yml`

Rules:

- Deploy only after tests and build pass.
- Use staging environment secrets.
- Run database migrations against staging only.
- Run smoke checks.
- Upload safe deployment summary.

Workflow: `.github/workflows/production-deploy.yml`

Rules:

- Deploy only from `main` or release tag.
- Require production environment approval.
- Create database backup before migrations.
- Run migrations with explicit production safeguards.
- Restart queue workers.
- Run smoke checks.
- Produce deployment summary.
- Link release tag, commit SHA, and readiness report.

## 17. Release Management

Version format:

```text
vMAJOR.MINOR.PATCH
```

Examples:

- `v1.0.0`
- `v1.1.0`
- `v1.1.1`

Release notes must include:

- Added.
- Changed.
- Fixed.
- Security.
- Migration notes.
- Backup/rollback notes.
- Known limitations.

Rules:

- Tag production releases.
- Keep a changelog or release notes.
- Do not tag code that failed required checks.
- Hotfix releases still need post-release review.

## 18. Rollback Governance

Rollback requires:

- Previous deployable image or commit.
- Database backup before migration.
- Clear migration rollback risk.
- Owner approval for database restore.
- Incident note if production users were affected.

Rules:

- Code rollback is preferred before database restore.
- Database restore is destructive and requires explicit approval.
- Rollback must produce a short post-incident note.

## 19. Issue Templates

Bug report must capture:

- What happened.
- Expected behavior.
- Steps to reproduce.
- Role/user type.
- Browser/device.
- Screenshot if UI.
- Logs if safe.

Feature request must capture:

- Business problem.
- User role.
- Workflow affected.
- Reports/exports affected.
- Permissions affected.
- Priority.

Production readiness issue must capture:

- Environment.
- Release version.
- Checklist item.
- Evidence link.
- Risk level.
- Owner.

Security review issue must capture:

- Affected module.
- Risk type.
- Data affected.
- Reproduction notes.
- Suggested mitigation.

## 20. Pull Request Template

Required PR sections:

```text
## Summary

## Scope

## Screenshots

## Tests Run

## Database/Migration Notes

## Security/Permission Notes

## Deployment Notes

## Rollback Notes

## Checklist
- [ ] Tests pass
- [ ] Permissions checked
- [ ] Docs updated
- [ ] No secrets committed
- [ ] No customer data committed
```

## 21. Artifact Rules

Allowed artifacts:

- Test reports.
- Coverage reports without secrets.
- Built frontend assets for CI review.
- Readiness reports with secrets scrubbed.
- Deployment summaries.

Forbidden artifacts:

- `.env` files.
- Database dumps.
- Customer exports.
- Backups.
- Private keys.
- Raw logs containing tokens, personal data, or business data.

## 22. AI Agent GitHub Rules

AI agents must:

- Read this document before GitHub, CI, PR, branch, commit, push, or release work.
- Read `docs/30-handler-communication-and-task-reporting.md` before starting GitHub work that needs status updates.
- Use a branch, not `main`.
- Keep changes scoped.
- Use official scaffolding commands when creating framework skeletons.
- Avoid large generated diffs unless scaffolding requires them.
- Run relevant checks before claiming work is complete.
- Summarize changed files and commands run.
- Never commit secrets or customer data.
- Never bypass branch protection or failed checks.
- Never force push without explicit user approval.

AI agents should minimize token usage:

- Use `rg` to inspect only relevant files.
- Do not paste full workflow logs unless asked.
- Summarize CI failures and include the failing command or job name.
- Explain GitHub changes to the Handler in simple non-technical language before starting and after finishing.

## 23. Production Acceptance Checklist

GitHub governance is production-ready when:

- `.github/` files are present.
- Branch protection is configured for `main` and `staging`.
- Required status checks are configured.
- PR template exists.
- Issue templates exist.
- CODEOWNERS exists.
- Dependabot is configured.
- CodeQL or approved code scanning is configured where available.
- Dependency review is configured where available.
- CI runs backend tests.
- CI runs frontend lint/tests/build.
- Docker build check runs.
- Staging and production environments exist.
- Production deploy requires approval.
- Release tags and notes are used.
- Rollback process is documented.
- Secrets are not committed.
- Artifacts are scrubbed.
- Documentation production audit from `docs/31-document-production-readiness-audit.md` has no unresolved release blockers when docs changed.

## 24. Official References

- GitHub branch protection and rulesets: https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-rulesets
- GitHub Actions workflow syntax: https://docs.github.com/en/actions/reference/workflows-and-actions/workflow-syntax
- GitHub Actions secure use: https://docs.github.com/en/actions/reference/security/secure-use
- GitHub environments and deployment protection: https://docs.github.com/en/actions/reference/workflows-and-actions/deployments-and-environments
- Managing environments: https://docs.github.com/en/actions/how-tos/deploy/configure-and-manage-deployments/manage-environments
- Dependabot version updates: https://docs.github.com/en/code-security/how-tos/secure-your-supply-chain/secure-your-dependencies/configuring-dependabot-version-updates
- Dependabot security updates: https://docs.github.com/en/code-security/how-tos/secure-your-supply-chain/secure-your-dependencies/configuring-dependabot-security-updates
- CodeQL advanced setup: https://docs.github.com/en/code-security/how-tos/find-and-fix-code-vulnerabilities/configure-code-scanning/configuring-advanced-setup-for-code-scanning
- Dependency review action: https://docs.github.com/en/code-security/concepts/supply-chain-security/about-dependency-review
