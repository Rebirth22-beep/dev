# 26 - Machine Readiness and Dependency Bootstrap

This document tells an AI agent, developer, or setup script how to inspect the machine before running Al-Ghani ERP.

The goal is simple:

```text
Check the PC first -> list what is installed -> install or download missing requirements with approval -> verify again -> then start the ERP
```

## 1. Core Rule

Do not start implementation, build, tests, migrations, or one-click startup until the machine readiness check passes.

If something is missing:

- Explain what is missing.
- Explain why it is needed.
- Ask for approval before installing system software.
- Prefer official sources.
- Verify the installation after download.
- Continue only after the requirement is available.

Never silently install or upgrade system software.

## 1A. Scaffolding Rule

When the project has no real application code yet, do not manually write the initial framework skeleton.

Use official generators:

```text
backend: composer create-project laravel/laravel backend "^13.0"
frontend: npm create vite@latest frontend -- --template react
```

Equivalent current official commands are allowed if they create the same planned stack.

Rules:

- Ask approval before any command that downloads packages.
- Use Composer or the official Laravel installer to create Laravel framework files.
- Use npm/Vite scaffolding to create the React/Vite app.
- Do not hand-write Laravel core files such as `artisan`, `bootstrap/app.php`, framework config skeletons, or initial Composer metadata.
- Do not hand-write the initial Vite app skeleton when the generator can create it.
- Do not manually create `vendor/` or `node_modules/`.
- After scaffolding, edit project-specific files normally through patches.
- If scaffolding fails because of network or missing tools, stop, report the failure, and ask for approval or a fix. Do not replace failed scaffolding with manually invented framework files.

## 2. Token And Output Budget

AI agents should minimize token usage while staying correct.

Rules:

- Use `rg` to find the relevant docs and sections.
- Read only the files and sections required for the task.
- Do not paste full docs, full generated files, or long command output into chat unless explicitly requested.
- Summarize results and cite file paths or section names.
- Prefer official scaffolding commands over manually generating large framework files in chat.
- Keep progress reports short.
- Follow `docs/30-handler-communication-and-task-reporting.md` so short updates still explain the task in plain language.

Handler update rule:

- Before setup starts, explain what will be checked.
- Before downloads, explain what will be downloaded and why.
- If a tool is missing, explain the missing tool in plain language.
- After setup finishes, explain what is ready, what failed, and the next step.

## 3. Readiness Modes

The checker should support these modes:

| Mode | Purpose |
| --- | --- |
| `check` | Read-only scan of the machine |
| `fix` | Install project dependencies after approval |
| `doctor` | Explain problems and recommended fixes |
| `bootstrap` | Prepare the project for first local run |
| `offline-report` | Write a report without downloading anything |

R1 must include `check`, `doctor`, and `bootstrap`.

R5 should include stronger evidence output for support and reliability.

## 4. Suggested Script Files

```text
scripts/setup/
|-- doctor.ps1
|-- doctor.sh
|-- install-local.ps1
|-- install-local.sh
|-- first-run-setup.ps1
`-- first-run-setup.sh

scripts/windows/
|-- Check-Environment.ps1
|-- Check-Health.ps1
|-- Start-AlGhaniERP.ps1
|-- Install-DesktopShortcut.ps1
`-- Install-LocalHttps.ps1
```

## 5. Machine Checks

Check operating system:

- Windows version
- Linux distribution if applicable
- CPU architecture
- Available RAM
- Free disk space
- Current user permissions
- Internet availability
- System time and timezone

Check developer tools:

- Git
- GitHub CLI optional for PR, CI, and release troubleshooting
- PHP 8.4
- Composer
- Node.js
- npm
- Docker
- Docker Compose
- PostgreSQL client tools
- Redis client tools if needed

Check project files:

- `SKILL.md`
- `ERP_MASTER_PLAN.md`
- `DIRECTORY_STRUCTURE.md`
- `frontend/package.json`
- `backend/composer.json`
- `.env.example`
- `docker-compose.yml`
- `docker-compose.prod.yml`
- `.github/workflows`
- `.github/dependabot.yml`
- `.github/PULL_REQUEST_TEMPLATE.md`
- `.github/CODEOWNERS`

Check generated dependency folders:

- `backend/vendor`
- `frontend/node_modules`
- `frontend/dist` or production build output when needed
- Laravel storage folders
- Laravel cache folders

Check environment:

- Root `.env` exists if the implementation needs it.
- Backend `.env` exists.
- Frontend `.env` exists.
- App key exists.
- Database credentials are configured.
- Redis credentials are configured.
- API base URL is configured.

Check services:

- Docker daemon running.
- PostgreSQL container or service reachable.
- Redis container or service reachable.
- Backend container or PHP runtime reachable.
- Frontend dev server or built assets available.

Check Laravel:

- Composer dependencies installed.
- App key generated.
- Storage link created if needed.
- Migrations status is readable.
- Queue worker can run.
- Scheduler can run.

Check frontend:

- npm dependencies installed.
- Vite can run.
- Frontend build can complete.
- Generated assets are present for production mode.

## 6. Download and Install Rules

System software installation needs explicit user approval:

- Git
- PHP
- Composer
- Node.js
- Docker Desktop
- PostgreSQL tools
- Redis tools
- Browser automation dependencies

Project dependency installation can be automated after approval:

```text
backend scaffold: composer create-project laravel/laravel backend "^13.0"
frontend scaffold: npm create vite@latest frontend -- --template react
backend: composer install
frontend: npm ci
frontend: npm run build
backend: php artisan key:generate
backend: php artisan migrate
```

Rules:

- Use scaffolding commands only when the target `backend/` or `frontend/` app does not already exist.
- Use `composer install`, not `composer update`, unless explicitly approved.
- Use `npm ci` when `package-lock.json` exists.
- Use `npm install` only when lockfile is intentionally absent.
- Do not run migrations against production without backup and explicit approval.
- Do not run seeders against production unless explicitly approved.
- Do not restore, import, reconcile, or delete data as part of dependency bootstrap.

## 7. Recommended Windows Bootstrap Flow

```text
1. Run scripts/setup/doctor.ps1 in check mode.
2. Confirm Git, PHP, Composer, Node, npm, Docker, and Docker Compose.
3. If system software is missing, show install plan and ask for approval.
4. Install missing system software from official sources.
5. Re-run doctor.ps1.
6. Scaffold Laravel backend with Composer if `backend/` does not exist.
7. Scaffold React/Vite frontend with npm/Vite if `frontend/` does not exist.
8. Copy env examples if env files are missing.
9. Install backend dependencies.
10. Install frontend dependencies.
11. Start Docker services.
12. Generate app key if missing.
13. Run migrations only for local/dev database.
14. Run frontend build.
15. Run backend health check.
16. Run frontend smoke check.
17. Write readiness report.
```

## 8. Recommended Docker Bootstrap Flow

```text
1. Confirm Docker is installed and running.
2. Confirm docker compose works.
3. Copy .env.example to .env if missing.
4. Build containers.
5. Start postgres and redis.
6. Install backend dependencies in backend container.
7. Install frontend dependencies in frontend container.
8. Run migrations.
9. Run tests.
10. Build frontend.
11. Run smoke checks.
```

## 9. Readiness Report Format

The checker should write a readable report:

```text
Machine Readiness Report

Date:
Machine:
Project root:
Mode:

Summary:
- Ready: yes/no
- Critical failures:
- Warnings:
- Actions performed:
- Actions requiring approval:
- GitHub readiness:

Checks:
- OS:
- Disk:
- Git:
- PHP:
- Composer:
- Node:
- npm:
- Docker:
- Docker Compose:
- GitHub workflow files:
- GitHub templates:
- Dependabot config:
- PostgreSQL:
- Redis:
- Backend dependencies:
- Frontend dependencies:
- Env files:
- App key:
- Migrations:
- Queue:
- Scheduler:
- Frontend build:
- Health endpoint:
- Backup folder:
```

Suggested output path:

```text
storage/readiness/machine-readiness-latest.json
storage/readiness/machine-readiness-latest.html
```

If the app is not built yet, write the report under:

```text
reports/readiness/
```

## 10. Failure Handling

If a check fails:

- Mark it as `critical`, `warning`, or `info`.
- Explain the problem in plain English.
- Show the exact command that failed.
- Show the recommended fix.
- Do not continue to risky steps.

Examples:

```text
Critical: Docker is not running.
Why it matters: PostgreSQL and Redis run through Docker.
Fix: Start Docker Desktop, then run doctor.ps1 again.
```

```text
Critical: frontend/node_modules is missing.
Why it matters: Vite cannot build the React app without npm packages.
Fix: Run npm ci inside frontend/.
```

```text
Warning: backup folder is not configured.
Why it matters: production use requires a tested backup destination.
Fix: configure backup path during first-run setup.
```

## 11. R1 to R7 Growth

R1:

- Check machine dependencies.
- Install project dependencies.
- Verify local database, Redis, backend, frontend, health, and backup folder.
- Produce readable readiness report.

R2:

- Verify theme, density, module toggles, print defaults, saved reports, and custom field configuration.

R3:

- Verify optional license service, offline activation, subscription connection, and plan configuration.

R4:

- Verify approval workflows, branch or warehouse defaults, enterprise roles, and high-risk permissions.

R5:

- Verify restore-test age, failed jobs, certificate expiry, disk space, incident contact, and support-readiness evidence.

R6:

- Verify public API, webhooks, integrations, plugins, PWA assets, and report-builder datasets.

R7:

- Verify multi-company, multi-branch, multi-warehouse, multi-currency, advanced tax regions, localization, and consolidation settings.

## 12. Acceptance Checklist

Machine readiness is accepted when:

- Read-only check mode works.
- Missing dependencies are reported clearly.
- Install mode asks before installing system software.
- Initial Laravel and Vite app skeletons are created by official scaffolding commands.
- GitHub governance files are present or explicitly planned before production.
- Project dependencies can be installed.
- Env files are detected or created from examples.
- Docker services can start.
- Backend health check passes.
- Frontend build passes.
- Backup folder check is included.
- Readiness report is written.
- No destructive business-data action runs during bootstrap.

## 13. Dependency Safety Rules

Dependency setup must be repeatable and safe for a non-technical operator.

Required rules:

- Check versions before installing or upgrading tools.
- Prefer project-local dependencies over global packages where possible.
- Use lockfiles once the project exists: `composer.lock` and `package-lock.json`.
- Use `composer install` and `npm ci` for repeatable installs after lockfiles exist.
- Ask before installing system software, changing PATH, changing services, or downloading large tools.
- Do not change production services during local setup.
- Do not run migrations, seeders, imports, restores, or destructive cleanup from machine-readiness checks unless the command is explicitly a safe dry run.
- Readiness reports must hide secrets and show practical next steps.
- Handler updates must explain missing tools as plain-language blockers, for example "the database service is not available yet" instead of only showing a technical error.
