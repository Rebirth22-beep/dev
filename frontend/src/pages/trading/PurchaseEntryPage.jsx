// Purchase entries list - placeholder.
// Implementation follows docs/15 section 28 (supplier invoice number,
// supplier batch, vehicle/driver optional, partial shipment).

export default function PurchaseEntryPage() {
  return (
    <div className="space-y-3">
      <header>
        <h1 className="text-xl font-semibold">Purchase Entry</h1>
        <p className="text-sm text-[var(--color-muted-foreground)]">
          Supplier invoice number, batches, expiry, partial shipments will appear here.
        </p>
      </header>
      <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-6 text-sm text-[var(--color-muted-foreground)]">
        No purchases yet.
      </div>
    </div>
  );
}
