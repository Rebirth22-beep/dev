// usePermission - check whether the current user has a permission key.

import { useAuthStore } from '@stores/authStore';

export function usePermission(permissionKey) {
  const hasPermission = useAuthStore((s) => s.hasPermission);
  return hasPermission(permissionKey);
}
