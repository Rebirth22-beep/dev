# 10 - Docker and VPS Deployment

The ERP should run locally and in production through Docker Compose.

For reliability and reputation planning, also follow `docs/19-reliability-sre-and-incident-response.md`.

Before installing dependencies, building containers, running tests, or starting the ERP, follow `docs/26-machine-readiness-and-dependency-bootstrap.md`.

For GitHub Actions, branch protection, environment approvals, release tags, and CI/CD governance, follow `docs/29-github-ci-cd-and-repository-governance.md`.

## 1. Local Services

Local Docker Compose services:

- `nginx`
- `backend`
- `frontend`
- `postgres`
- `redis`
- `queue`
- `scheduler`

Local ports can be configured in `.env`.

## 2. Production Services

Production Docker Compose services:

- `nginx`: public web server and reverse proxy
- `backend`: PHP-FPM Laravel app
- `queue`: Laravel queue worker
- `scheduler`: Laravel scheduler
- `postgres`: PostgreSQL database
- `redis`: cache and queues

Frontend is built into static files and served by Nginx.

## 3. Environment Variables

Root `.env.example` should include:

```text
APP_NAME=Al-Ghani ERP
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=al_ghani_erp
DB_USERNAME=al_ghani
DB_PASSWORD=change_me

REDIS_HOST=redis
REDIS_PORT=6379

CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

VITE_API_BASE_URL=http://localhost/api/v1
```

Production uses strong secrets and `APP_DEBUG=false`.

## 4. Docker Folder Plan

```text
docker/
|-- nginx/
|   |-- nginx.conf
|   `-- default.conf
|-- php/
|   `-- Dockerfile
|-- node/
|   `-- Dockerfile
|-- postgres/
|   |-- init.sql
|   `-- backups/
`-- redis/
    `-- redis.conf
```

## 5. Local Development Flow

1. Run the machine readiness check.
2. Install or download missing requirements only after approval.
3. Copy `.env.example` to `.env`.
4. Start Docker Compose.
5. Install backend dependencies.
6. Generate app key.
7. Run migrations and seeders.
8. Install frontend dependencies.
9. Start frontend dev server or use containerized frontend.
10. Login with seeded admin user.

Exact commands should be added once the application code exists.

## 6. One-Click Local Setup

R1 must include a local one-click setup and startup path for non-technical shop use. This is separate from Docker development and VPS production deployment.

Local one-click goals:

- Check machine dependencies before startup.
- Download or install missing project dependencies only after approval.
- Start required services.
- Verify app health before opening the ERP.
- Open the ERP only when critical checks pass.
- Open a readable health or readiness report when checks fail.
- Write a startup log.
- Support dry-run mode.
- Avoid data-changing actions during normal startup.

Suggested script files:

```text
scripts/windows/Start-AlGhaniERP.ps1
scripts/windows/Stop-AlGhaniERP.ps1
scripts/windows/Install-DesktopShortcut.ps1
scripts/windows/Install-LocalHttps.ps1
scripts/windows/Check-Environment.ps1
scripts/windows/Check-Health.ps1
scripts/windows/Run-Backup.ps1
scripts/windows/Verify-BackupRestore.ps1
scripts/setup/doctor.ps1
scripts/setup/first-run-setup.ps1
```

Startup checks:

- App URL responds.
- API health endpoint returns success.
- Database connection works.
- Migrations are current.
- Storage path is writable.
- Backup folder exists and is writable.
- Last backup status is visible.
- Queue and scheduler status are visible where configured.
- HTTPS or local URL status is visible.

First-run setup:

- Create owner account.
- Set company name, address, phone, and logo if available.
- Set fiscal year start.
- Set currency label.
- Set tax mode.
- Choose backup destination.
- Run backup destination test.
- Show readiness checklist.

Release mapping:

- R1: local shortcut, first-run setup, health page, backup folder check, startup log.
- R2: appearance, density, module toggles, print defaults, and saved report defaults during setup.
- R3: optional offline license activation or online subscription connection.
- R4: enterprise role, approval, branch, and warehouse defaults.
- R5: certificate expiry, restore-test age, failed job, disk space, and incident contact checks.
- R6: plugin, webhook, public API, and PWA checks.
- R7: multi-company, currency, tax-region, branch, warehouse, and localization checks.

## 7. Production Deployment Flow

Manual infrastructure flow:

1. Provision VPS.
2. Install Docker and Docker Compose.
3. Create production `.env`.
4. Configure domain DNS.
5. Configure Nginx and HTTPS.
6. Configure backups.
7. Confirm queue and scheduler service definitions.

GitHub deployment flow:

1. Merge reviewed code to `staging`.
2. Run staging CI and deployment workflow.
3. Run staging smoke checks.
4. Merge reviewed release PR to `main`.
5. Create or use release tag where appropriate.
6. Run production deployment workflow through GitHub `production` environment.
7. Require production approval where available.
8. Create database backup before migrations.
9. Build or pull production images.
10. Run migrations with production safeguards.
11. Restart services and queue workers.
12. Run production smoke checks.
13. Write deployment summary with commit SHA, image tag, smoke status, and rollback note.

## 8. Nginx Responsibilities

Nginx should:

- Terminate HTTPS.
- Serve frontend static files.
- Proxy API requests to Laravel.
- Serve uploaded public files where appropriate.
- Apply upload size limits.
- Apply cache headers for static assets.

## 9. PostgreSQL Operations

Rules:

- Database is not exposed publicly.
- Backups run daily at minimum.
- Backups include timestamped file names.
- Restore procedure is documented and tested.
- Production migrations run through deployment process.

Backup plan:

- Daily database dump.
- Keep recent backups locally.
- Copy backups to separate storage when available.
- Log backup success/failure.
- Alert admin on failure when notification module is available.

## 10. Redis Operations

Redis is used for:

- Queue jobs
- Cache
- Rate-limit backing
- Optional sessions

Rules:

- Redis is not exposed publicly.
- Redis password can be configured in production.
- Queue worker must restart on deployment.

## 11. Queue and Scheduler

Queue worker handles:

- Report exports
- Imports
- Backup verification
- Future notifications

Scheduler handles:

- Backups
- Cleanup jobs
- Future recurring reports
- Future notification checks

## 12. Production Smoke Checks

After deployment:

- App loads.
- API health endpoint returns success.
- Login works.
- Dashboard loads.
- Database connection works.
- Redis connection works.
- Queue worker processes a test job.
- Scheduler runs.
- A backup can be created.
- Frontend build assets load correctly.
- Readiness report is readable.
- Startup or deployment logs identify failures clearly.

## 13. Rollback Plan

Rollback should include:

- Keep previous image tag.
- Keep database backup before migrations.
- Document migration rollback risk.
- Roll back code first.
- Restore database only when required and approved.
- Link rollback to GitHub release, deployment run, or incident note.
- Require explicit approval before database restore.

## 14. Monitoring Plan

Minimum production monitoring:

- Disk space
- Database backup success
- Queue failures
- Laravel logs
- Nginx errors
- CPU and memory
- SSL certificate expiry

Monitoring must connect to the release and incident process:

- Critical alerts should have runbooks.
- Failed backups should notify the responsible admin.
- Queue failures should be visible before customers report issues.
- Deployment smoke checks should run after every production deploy.

Future enterprise monitoring:

- User activity dashboard
- Failed login alerts
- Stock alert notifications
- Report export failures

## 15. Production Deployment Hardening

Production deployment must protect customer data first and speed second.

Required rules:

- Store production secrets outside Git and outside planning docs.
- Use different credentials for local, staging, and production.
- Run production with `APP_ENV=production` and `APP_DEBUG=false`.
- Use HTTPS with automatic certificate renewal where possible.
- Keep PostgreSQL, Redis, queue dashboards, admin-only tools, and internal ports off the public internet.
- Run database backups before migrations that can affect existing data.
- Deploy through staging first when the change touches database, auth, money, stock, reports, setup, or deployment files.
- Run smoke checks immediately after deployment.
- Keep the previous Docker image or release artifact available for rollback.
- Do not restore production data without explicit approval and a written reason.
- Rotate secrets after suspected leaks, staff departure, or deployment account compromise.
- Log deploy version, Git commit, deploy time, migration status, smoke result, and rollback target.
- Handler updates must explain what was deployed, whether checks passed, and what to do if customers report a problem.
