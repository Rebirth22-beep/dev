// AppShell - the layout used by every authenticated route.

import { Suspense } from 'react';
import { Outlet } from 'react-router-dom';
import { Sidebar } from './Sidebar.jsx';
import { Topbar } from './Topbar.jsx';
import { Spinner } from '@components/ui/Spinner.jsx';

export function AppShell() {
  return (
    <div className="h-full w-full flex">
      <Sidebar />
      <div className="flex-1 flex flex-col min-w-0">
        <Topbar />
        <main className="flex-1 overflow-y-auto p-4 md:p-6 bg-[var(--color-surface)]">
          <Suspense
            fallback={
              <div className="flex items-center gap-2 text-sm text-[var(--color-muted-foreground)]">
                <Spinner /> Loading...
              </div>
            }
          >
            <Outlet />
          </Suspense>
        </main>
      </div>
    </div>
  );
}
