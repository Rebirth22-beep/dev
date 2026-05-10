// Button - shared component used by all pages.
// Tones map to design tokens defined in styles/globals.css.

import clsx from 'clsx';

const VARIANT_CLASSES = {
  primary:
    'bg-[var(--color-primary)] text-[var(--color-primary-foreground)] hover:opacity-90 disabled:opacity-50',
  secondary:
    'bg-[var(--color-surface-muted)] text-[var(--color-foreground)] border border-[var(--color-border)] hover:bg-[var(--color-surface-elevated)] disabled:opacity-50',
  ghost:
    'bg-transparent text-[var(--color-foreground)] hover:bg-[var(--color-surface-muted)] disabled:opacity-50',
  danger:
    'bg-[var(--color-danger)] text-white hover:opacity-90 disabled:opacity-50',
};

const SIZE_CLASSES = {
  sm: 'h-8 px-3 text-sm',
  md: 'h-10 px-4 text-sm',
  lg: 'h-11 px-5 text-base',
};

export function Button({
  type = 'button',
  variant = 'primary',
  size = 'md',
  className = '',
  disabled = false,
  loading = false,
  children,
  ...rest
}) {
  return (
    <button
      type={type}
      disabled={disabled || loading}
      className={clsx(
        'inline-flex items-center justify-center gap-2 rounded-[var(--radius-md)] font-medium',
        'transition-colors focus-visible:outline-2 focus-visible:outline-[var(--color-primary)]',
        VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.primary,
        SIZE_CLASSES[size] ?? SIZE_CLASSES.md,
        className,
      )}
      {...rest}
    >
      {loading ? 'Working...' : children}
    </button>
  );
}
