# Al-Ghani ERP

Trading, agricultural, inventory, accounting, and operations ERP built for local shops first and growing toward enterprise use.

> Stack: Laravel 13 + PHP 8.4 + PostgreSQL 18 + Redis 8 backend, React 19 + Vite 8 + Tailwind CSS v4 frontend, Docker Compose for local services.

## Repository layout

```
.
|-- backend/                 Laravel API (created by Composer when scaffolded on the host)
|-- frontend/                React + Vite frontend (scaffolded)
|-- docker/                  Compose service configs (postgres, redis)
|-- docs/                    Planning documents (32 split docs + audits)
|-- scripts/                 Setup, doctor, and one-click helpers (planned)
|-- .github/                 CI, governance, and PR templates (planned)
|-- docker-compose.yml       Local PostgreSQL + Redis stack
|-- .env.example             Root environment example (Compose defaults)
|-- ERP_MASTER_PLAN.md       Executive blueprint
|-- SKILL.md                 AI operating rules
|-- DIRECTORY_STRUCTURE.md   Planned target structure
```

For the full plan, read these in order:

1. `SKILL.md`
2. `ERP_MASTER_PLAN.md`
3. `DIRECTORY_STRUCTURE.md`
4. `docs/01-architecture-and-stack.md`
5. The remaining files listed in `SKILL.md` section 13.

## First-time setup (Windows host)

You need: PHP 8.4, Composer, Node.js 22+, npm 10+, Docker Desktop, Git.

1. Open the current repo root and copy the root environment file:

   ```powershell
   cd "E:\dev\al-ghani-erp"
   copy .env.example .env
   ```

2. Verify the Laravel backend scaffold:

   ```powershell
   cd backend
   php artisan about --only=environment
   cd ..
   ```

   If the backend ever needs to be rebuilt, use Composer or the official Laravel installer. Do not manually create Laravel framework files.

3. Install frontend dependencies if `node_modules/` is not present:

   ```powershell
   cd frontend
   copy .env.example .env
   npm install
   cd ..
   ```

4. Start local data services:

   ```powershell
   docker compose up -d
   ```

5. Run the apps in two terminals:

   ```powershell
   # Terminal 1 - backend
   cd backend
   php artisan serve

   # Terminal 2 - frontend
   cd frontend
   npm run dev
   ```

   Frontend dev server: <http://localhost:5173/>
   Backend API:        <http://localhost:8000/api/v1>

## Project rules (short list)

- Money is stored as integer paisas. UI converts to rupees only at display.
- Backend business logic lives in services, not controllers.
- Frontend HTTP calls live in services, not pages.
- Reusable UI lives in `frontend/src/components/`. Pages compose components.
- Custom Lucide icons go through `<AppIcon name="..." />`.
- Motion animation is used only through shared wrappers.
- The Handler is kept informed in plain language at start, during, and at end of risky work (`docs/30`).
- `node_modules/`, `vendor/`, `.env`, backups, and dumps are never committed.

See `SKILL.md` for the complete rule set.

## Status

- **R0 (Blueprint):** complete and audited (`docs/31`, `docs/32`).
- **R1 (Production core):** in progress. Frontend skeleton exists, Laravel backend scaffold exists, PostgreSQL/Redis Docker Compose exists, and project-specific backend/API modules are still being layered in.

## License and ownership

Internal project. See `docs/17-monetization-and-licensing.md` for plan-mode and private-mode behavior.
