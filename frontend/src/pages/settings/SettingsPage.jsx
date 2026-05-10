export default function SettingsPage() {
  return (
    <div className="space-y-3">
      <header>
        <h1 className="text-xl font-semibold">Settings</h1>
        <p className="text-sm text-[var(--color-muted-foreground)]">
          Company, fiscal year, tax mode, modules, WhatsApp templates, pricing method, print defaults, and Access import.
        </p>
      </header>
      <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-6 text-sm text-[var(--color-muted-foreground)]">
        Tab configuration will appear here in R1.
      </div>
    </div>
  );
}
