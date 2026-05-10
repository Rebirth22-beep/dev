// AppIcon - the only place lucide-react is imported.
// Pages must use <AppIcon name="..." /> instead of importing icons directly.
// This keeps icon usage consistent and lets us swap libraries later.

import * as Icons from 'lucide-react';

export function AppIcon({ name, size = 18, className = '', strokeWidth = 1.75, ...rest }) {
  const Icon = Icons[name];
  if (!Icon) {
    if (import.meta.env.DEV) {
      console.warn(`[AppIcon] Unknown icon name: "${name}"`);
    }
    return null;
  }
  return <Icon size={size} className={className} strokeWidth={strokeWidth} aria-hidden="true" {...rest} />;
}
