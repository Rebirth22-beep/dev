export default function ProductsPage() {
  return (
    <div className="space-y-3">
      <header>
        <h1 className="text-xl font-semibold">Products</h1>
        <p className="text-sm text-[var(--color-muted-foreground)]">
          Product master, batches, units-per-carton, and price suggestions land here.
        </p>
      </header>
      <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-6 text-sm text-[var(--color-muted-foreground)]">
        No products yet.
      </div>
    </div>
  );
}
