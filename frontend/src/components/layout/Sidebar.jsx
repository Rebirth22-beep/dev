// Sidebar - left navigation. Items are read from a single config so
// adding a new module is a one-place change.

import { NavLink } from 'react-router-dom';
import clsx from 'clsx';
import { ROUTES } from '@constants/routes';
import { AppIcon } from '@components/ui/AppIcon.jsx';

const NAV_GROUPS = [
  {
    label: 'Overview',
    items: [{ to: ROUTES.DASHBOARD, label: 'Dashboard', icon: 'LayoutDashboard' }],
  },
  {
    label: 'Trading',
    items: [
      { to: ROUTES.SALES_INVOICES, label: 'Sales Invoices', icon: 'FileText' },
      { to: ROUTES.PURCHASE_ENTRY, label: 'Purchase Entry', icon: 'PackagePlus' },
    ],
  },
  {
    label: 'Parties',
    items: [
      { to: ROUTES.CUSTOMERS, label: 'Customers', icon: 'Users' },
      { to: ROUTES.SUPPLIERS, label: 'Suppliers', icon: 'Truck' },
    ],
  },
  {
    label: 'Stock',
    items: [{ to: ROUTES.PRODUCTS, label: 'Products', icon: 'Boxes' }],
  },
  {
    label: 'Reports',
    items: [{ to: ROUTES.REPORTS, label: 'Reports', icon: 'BarChart3' }],
  },
  {
    label: 'Settings',
    items: [{ to: ROUTES.SETTINGS, label: 'Settings', icon: 'Settings' }],
  },
];

export function Sidebar() {
  return (
    <aside
      className="hidden md:flex flex-col border-r border-[var(--color-border)] bg-[var(--color-surface-muted)]"
      style={{ width: 'var(--sidebar-width-expanded)' }}
    >
      <div className="h-14 flex items-center px-4 border-b border-[var(--color-border)]">
        <span className="font-semibold text-[15px]">Al-Ghani ERP</span>
      </div>
      <nav className="flex-1 overflow-y-auto px-2 py-3 space-y-4">
        {NAV_GROUPS.map((group) => (
          <div key={group.label}>
            <div className="px-2 pb-1 text-[11px] uppercase tracking-wide text-[var(--color-muted-foreground)]">
              {group.label}
            </div>
            <ul className="space-y-0.5">
              {group.items.map((item) => (
                <li key={item.to}>
                  <NavLink
                    to={item.to}
                    className={({ isActive }) =>
                      clsx(
                        'flex items-center gap-2 rounded-[var(--radius-sm)] px-2 py-1.5 text-sm',
                        isActive
                          ? 'bg-[var(--color-surface-elevated)] text-[var(--color-primary)] font-medium'
                          : 'text-[var(--color-foreground)] hover:bg-[var(--color-surface-elevated)]',
                      )
                    }
                  >
                    <AppIcon name={item.icon} size={16} />
                    <span>{item.label}</span>
                  </NavLink>
                </li>
              ))}
            </ul>
          </div>
        ))}
      </nav>
    </aside>
  );
}
