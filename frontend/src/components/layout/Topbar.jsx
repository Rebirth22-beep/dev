// Topbar - global search placeholder, fiscal year context, user menu.

import { useAuth } from '@hooks/useAuth';
import { Button } from '@components/ui/Button.jsx';
import { AppIcon } from '@components/ui/AppIcon.jsx';

export function Topbar() {
  const { user, logout } = useAuth();
  return (
    <header className="app-topbar h-14 flex items-center justify-between gap-4 px-4 border-b border-[var(--color-border)] bg-[var(--color-surface)]">
      <div className="flex items-center gap-2 text-sm text-[var(--color-muted-foreground)]">
        <AppIcon name="Search" size={16} />
        <span>Search (coming soon)</span>
      </div>
      <div className="flex items-center gap-3">
        <span className="text-sm text-[var(--color-muted-foreground)]">
          {user?.name ?? 'Guest'}
        </span>
        <Button variant="ghost" size="sm" onClick={logout}>
          <AppIcon name="LogOut" size={16} />
          Logout
        </Button>
      </div>
    </header>
  );
}
