# Al-Ghani ERP - Frontend

React 19 + Vite 8 + Tailwind CSS v4. JavaScript JSX-first per the project plan.

This folder is the frontend half of the Al-Ghani ERP. The backend (Laravel 13) lives in the sibling `backend/` folder.

## Prerequisites (Windows host)

- Node.js 22+ and npm 10+ (matches the development sandbox).
- A modern browser (Chrome, Firefox, Edge).

## First-time setup

```powershell
cd frontend
copy .env.example .env
npm install
```

`npm install` reads `package.json` and downloads everything into `node_modules/`. This folder is `.gitignore`d and must never be committed.

## Run the dev server

```powershell
npm run dev
```

Open `http://localhost:5173/`. Without a running backend the login form will not authenticate, but the routing, theme, and shell are all visible.

## Available scripts

| Command            | What it does                          |
| ------------------ | ------------------------------------- |
| `npm run dev`      | Start the Vite dev server.            |
| `npm run build`    | Production build into `dist/`.        |
| `npm run preview`  | Serve the production build locally.   |
| `npm run lint`     | Run ESLint.                           |
| `npm run format`   | Run Prettier on `src/`.               |
| `npm run test`     | Run Vitest in watch mode.             |
| `npm run test:run` | Run Vitest once (CI mode).            |
| `npm run test:e2e` | Run Playwright end-to-end tests.      |

## Folder map

See `../DIRECTORY_STRUCTURE.md` for the full plan. The current scaffold has:

- `src/router/` - React Router setup, route table, lazy routes, guards.
- `src/pages/` - one folder per ERP module.
- `src/components/` - reusable UI (`ui/`, `layout/`, etc.).
- `src/services/` - one file per backend module. **Pages must call hooks; hooks call services. Pages must not call axios directly.**
- `src/hooks/` - reusable business and UI hooks.
- `src/stores/` - Zustand stores for shared frontend state.
- `src/constants/` - routes, API endpoints, roles, permissions, statuses.
- `src/config/` - axios client, query client.
- `src/utils/` - money helpers, date helpers, motion presets.
- `src/styles/` - global tokens and print styles.

## Project rules (short list)

- Money is stored as integer paisas. UI converts to rupees only at display.
- One configured Axios instance (`src/config/axios.js`) is the only HTTP client.
- All endpoints come from `src/constants/apiEndpoints.js`.
- All routes come from `src/constants/routes.js`.
- All Lucide icons go through `<AppIcon name="..." />`.
- Motion is only used through shared wrappers, never inline on pages.
- Pages handle loading, empty, error, and permission-denied states.
- Frontend role checks only hide UI; backend policies are the real security.
