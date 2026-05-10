// Dashboard placeholder. KPIs, charts, alerts, and recent bills land here.
// Implementation follows docs/27 (visual analytics) and docs/06 (route plan).

export default function DashboardPage() {
  return (
    <div className="space-y-4">
      <header>
        <h1 className="text-xl font-semibold">Dashboard</h1>
        <p className="text-sm text-[var(--color-muted-foreground)]">
          KPIs, sales/purchase trends, stock alerts, and recent bills will appear here.
        </p>
      </header>
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        {['Sales today', 'Purchases today', 'Receivables', 'Payables'].map((label) => (
          <div
            key={label}
            className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-4"
          >
            <div className="text-xs uppercase tracking-wide text-[var(--color-muted-foreground)]">
              {label}
            </div>
            <div className="mt-1 text-lg font-semibold tabular-nums">Rs 0.00</div>
          </div>
        ))}
      </div>
    </div>
  );
}
