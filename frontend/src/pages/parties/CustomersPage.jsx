export default function CustomersPage() {
  return (
    <div className="space-y-3">
      <header>
        <h1 className="text-xl font-semibold">Customers</h1>
        <p className="text-sm text-[var(--color-muted-foreground)]">
          Customer list, ledger, and balance views land here.
        </p>
      </header>
      <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-6 text-sm text-[var(--color-muted-foreground)]">
        No customers yet.
      </div>
    </div>
  );
}
