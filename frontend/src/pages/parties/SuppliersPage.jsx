export default function SuppliersPage() {
  return (
    <div className="space-y-3">
      <header>
        <h1 className="text-xl font-semibold">Suppliers</h1>
        <p className="text-sm text-[var(--color-muted-foreground)]">
          Supplier list, ledger, and balance views land here.
        </p>
      </header>
      <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-6 text-sm text-[var(--color-muted-foreground)]">
        No suppliers yet.
      </div>
    </div>
  );
}
