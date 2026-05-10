// Sale invoice API calls.
// All amounts from the backend are in paisas (integers).
// Convert to rupees for display: paisas / 100.

import { apiClient } from '@config/axios';
import { API_ENDPOINTS } from '@constants/apiEndpoints';

export const saleInvoiceService = {
  /**
   * Fetch a paginated list of invoices.
   * @param {object} params - Optional filters: status, from, to, customer_id, page, per_page
   * @returns {{ data: object[], meta: object }}
   */
  async list(params = {}) {
    const res = await apiClient.get(API_ENDPOINTS.SALE_INVOICES, { params });
    return res.data; // { data: [...], meta: { current_page, total, ... } }
  },

  /**
   * Load a single invoice with its line items.
   * @param {number} id
   * @returns {object} invoice
   */
  async get(id) {
    const res = await apiClient.get(API_ENDPOINTS.SALE_INVOICE_DETAIL(id));
    return res.data?.data;
  },

  /**
   * Create a new draft invoice.
   * Lines must include unit_price_paisas, discount_paisas, tax_paisas as integers.
   * @param {object} payload
   * @returns {object} created invoice
   */
  async create(payload) {
    const res = await apiClient.post(API_ENDPOINTS.SALE_INVOICES, payload);
    return res.data?.data;
  },

  /**
   * Post a draft invoice — records stock movements and locks the document.
   * @param {number} id
   * @returns {object} updated invoice
   */
  async post(id) {
    const res = await apiClient.post(API_ENDPOINTS.SALE_INVOICE_POST(id));
    return res.data?.data;
  },

  /**
   * Cancel a posted invoice — reverses stock movements.
   * @param {number} id
   * @returns {object} updated invoice
   */
  async cancel(id) {
    const res = await apiClient.post(API_ENDPOINTS.SALE_INVOICE_CANCEL(id));
    return res.data?.data;
  },
};
