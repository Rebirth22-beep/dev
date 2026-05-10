// Auth store - holds the current user, token, role, and permissions.
// Backend is the source of truth; the store mirrors what /auth/me returns.

import { create } from 'zustand';

const TOKEN_STORAGE_KEY = 'al_ghani_auth_token';

function loadInitialToken() {
  try {
    return window.localStorage.getItem(TOKEN_STORAGE_KEY) || null;
  } catch {
    return null;
  }
}

export const useAuthStore = create((set, get) => ({
  token: loadInitialToken(),
  user: null,
  permissions: [],
  isAuthenticated: Boolean(loadInitialToken()),

  setToken(token) {
    try {
      if (token) {
        window.localStorage.setItem(TOKEN_STORAGE_KEY, token);
      } else {
        window.localStorage.removeItem(TOKEN_STORAGE_KEY);
      }
    } catch {
      // Local storage may be unavailable in private mode; ignore silently.
    }
    set({ token, isAuthenticated: Boolean(token) });
  },

  setSession({ user, permissions = [], token }) {
    if (token !== undefined) {
      get().setToken(token);
    }
    set({
      user,
      permissions,
      isAuthenticated: Boolean(token ?? get().token),
    });
  },

  clearSession() {
    get().setToken(null);
    set({ user: null, permissions: [], isAuthenticated: false });
  },

  hasPermission(key) {
    if (!key) return true;
    const { permissions, user } = get();
    if (user?.role === 'admin') return true;
    return permissions.includes(key);
  },
}));
