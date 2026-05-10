// One configured Axios instance for the entire frontend.
// Rule (docs/01, docs/03, docs/28): all HTTP calls go through this single client.

import axios from 'axios';

const baseURL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000';

export const apiClient = axios.create({
  baseURL,
  withCredentials: false,
  timeout: 30_000,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
});

// Request interceptor: attach Sanctum bearer token if present.
apiClient.interceptors.request.use((config) => {
  const token = readAuthToken();
  if (token) {
    config.headers = config.headers || {};
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Response interceptor: normalize error envelope (docs/05).
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    const payload = error?.response?.data;
    if (payload && typeof payload === 'object') {
      error.message = payload.message || error.message;
      error.errors = payload.errors || {};
      error.status = error.response?.status;
    }
    return Promise.reject(error);
  },
);

// The auth store writes the token to localStorage so the API client
// can read it on every request without importing the store directly.
// This keeps the dependency direction one-way (config -> nothing).
function readAuthToken() {
  try {
    const raw = window.localStorage.getItem('al_ghani_auth_token');
    return raw || null;
  } catch {
    return null;
  }
}
