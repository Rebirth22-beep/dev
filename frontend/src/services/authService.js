// Auth service - thin wrapper over /api/v1/auth endpoints.
// Pages must call hooks; hooks call this service. Pages must not call axios directly.

import { apiClient } from '@config/axios';
import { API_ENDPOINTS } from '@constants/apiEndpoints';

export const authService = {
  async login({ email, password }) {
    const response = await apiClient.post(API_ENDPOINTS.AUTH_LOGIN, { email, password });
    return response.data?.data ?? null;
  },

  async logout() {
    const response = await apiClient.post(API_ENDPOINTS.AUTH_LOGOUT);
    return response.data?.data ?? null;
  },

  async me() {
    const response = await apiClient.get(API_ENDPOINTS.AUTH_ME);
    return response.data?.data ?? null;
  },
};
