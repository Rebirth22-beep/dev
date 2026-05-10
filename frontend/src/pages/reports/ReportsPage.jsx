export default function ReportsPage() {
  return (
    <div className="space-y-3">
      <header>
        <h1 className="text-xl font-semibold">Reports</h1>
        <p className="text-sm text-[var(--color-muted-foreground)]">
          Sales register, purchase register, recovery aging, per-item profit, cash book and more.
        </p>
      </header>
      <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-6 text-sm text-[var(--color-muted-foreground)]">
        Report catalog will load from the backend.
      </div>
    </div>
  );
}
