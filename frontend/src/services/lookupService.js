// Lightweight lookup calls used by form dropdowns.
// These return simple id+name lists, not full paginated resources.

import { apiClient } from '@config/axios';
import { API_ENDPOINTS } from '@constants/apiEndpoints';

export const lookupService = {
  /**
   * Fetch active customers for a dropdown.
   * @param {string} search - Optional name/phone filter
   * @returns {{ id: number, name: string, phone: string|null }[]}
   */
  async customers(search = '') {
    const res = await apiClient.get(API_ENDPOINTS.CUSTOMERS, {
      params: search ? { search } : {},
    });
    return res.data?.data ?? [];
  },

  /**
   * Fetch active products for an invoice line-item dropdown.
   * @param {string} search - Optional name/SKU filter
   * @returns {{ id: number, name: string, unit: string, sku: string|null, default_sale_price_paisas: number }[]}
   */
  async products(search = '') {
    const res = await apiClient.get(API_ENDPOINTS.PRODUCT_LOOKUP, {
      params: search ? { search } : {},
    });
    return res.data?.data ?? [];
  },
};
