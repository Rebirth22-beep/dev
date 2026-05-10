// useAuth - convenience hook for auth state and actions.

import { useCallback } from 'react';
import { useAuthStore } from '@stores/authStore';
import { authService } from '@services/authService';

export function useAuth() {
  const token = useAuthStore((s) => s.token);
  const user = useAuthStore((s) => s.user);
  const permissions = useAuthStore((s) => s.permissions);
  const isAuthenticated = useAuthStore((s) => s.isAuthenticated);
  const setSession = useAuthStore((s) => s.setSession);
  const clearSession = useAuthStore((s) => s.clearSession);
  const hasPermission = useAuthStore((s) => s.hasPermission);

  const login = useCallback(
    async (credentials) => {
      const result = await authService.login(credentials);
      if (result?.token) {
        setSession({
          user: result.user,
          permissions: result.permissions ?? [],
          token: result.token,
        });
      }
      return result;
    },
    [setSession],
  );

  const logout = useCallback(async () => {
    try {
      await authService.logout();
    } finally {
      clearSession();
    }
  }, [clearSession]);

  return {
    token,
    user,
    permissions,
    isAuthenticated,
    hasPermission,
    login,
    logout,
  };
}
