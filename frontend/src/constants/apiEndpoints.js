// Backend API endpoint paths.
// Rule (docs/05, docs/28): every endpoint lives in this one file.
// Service files import from here. Pages must not contain endpoint strings.

const PREFIX = '/api/v1';

export const API_ENDPOINTS = Object.freeze({
  // Auth
  AUTH_LOGIN: `${PREFIX}/auth/login`,
  AUTH_LOGOUT: `${PREFIX}/auth/logout`,
  AUTH_ME: `${PREFIX}/auth/me`,

  // Dashboard
  DASHBOARD: `${PREFIX}/dashboard`,

  // Sales
  SALE_INVOICES: `${PREFIX}/sale-invoices`,
  SALE_INVOICE_DETAIL: (id) => `${PREFIX}/sale-invoices/${id}`,
  SALE_INVOICE_POST: (id) => `${PREFIX}/sale-invoices/${id}/post`,
  SALE_INVOICE_CANCEL: (id) => `${PREFIX}/sale-invoices/${id}/cancel`,
  SALE_INVOICE_PRINT: (id) => `${PREFIX}/sale-invoices/${id}/print`,

  // Purchases
  PURCHASE_ENTRIES: `${PREFIX}/purchase-entries`,
  PURCHASE_ENTRY_DETAIL: (id) => `${PREFIX}/purchase-entries/${id}`,
  PURCHASE_ENTRY_POST: (id) => `${PREFIX}/purchase-entries/${id}/post`,
  PURCHASE_ENTRY_CANCEL: (id) => `${PREFIX}/purchase-entries/${id}/cancel`,

  // Returns
  SALES_RETURNS: `${PREFIX}/sales-returns`,
  PURCHASE_RETURNS: `${PREFIX}/purchase-returns`,

  // Parties
  CUSTOMERS: `${PREFIX}/customers`,
  CUSTOMER_LEDGER: (id) => `${PREFIX}/customers/${id}/ledger`,
  SUPPLIERS: `${PREFIX}/suppliers`,
  SUPPLIER_LEDGER: (id) => `${PREFIX}/suppliers/${id}/ledger`,
  PARTNERS: `${PREFIX}/partners`,
  PARTY_LEDGER: `${PREFIX}/party-ledger`,
  PARTY_LOOKUP: `${PREFIX}/party-lookup`,
  ACCOUNT_SEARCH: `${PREFIX}/account-search`,

  // Workers
  WORKERS: `${PREFIX}/workers`,
  WORKER_ATTENDANCE: (id) => `${PREFIX}/workers/${id}/attendance`,
  WORKER_SALARY: (id) => `${PREFIX}/workers/${id}/salary`,

  // Products
  PRODUCTS: `${PREFIX}/products`,
  PRODUCT_LOOKUP: `${PREFIX}/product-lookup`,
  PRODUCT_BATCHES: (id) => `${PREFIX}/products/${id}/batches`,
  PRODUCT_PRICE_SUGGESTION: (id) => `${PREFIX}/products/${id}/price-suggestion`,

  // Stock
  BATCHES: `${PREFIX}/batches`,
  STOCK_ALERTS: `${PREFIX}/stock-alerts`,
  STOCK_ADJUSTMENTS: `${PREFIX}/stock-adjustments`,

  // Accounts
  GENERAL_LEDGER: `${PREFIX}/accounts/general-ledger`,
  TRIAL_BALANCE: `${PREFIX}/accounts/trial-balance`,
  PROFIT_LOSS: `${PREFIX}/accounts/profit-loss`,
  BALANCE_SHEET: `${PREFIX}/accounts/balance-sheet`,
  CASH_FLOW: `${PREFIX}/accounts/cash-flow`,
  CHART_OF_ACCOUNTS: `${PREFIX}/accounts/chart-of-accounts`,

  // Reports
  REPORT_CATALOG: `${PREFIX}/reports/catalog`,
  REPORT_VISUALS: (reportId) => `${PREFIX}/reports/${reportId}/visuals`,
  REPORT_DRILLDOWN: (reportId) => `${PREFIX}/reports/${reportId}/drilldown`,
  REPORT_EXPORT: `${PREFIX}/reports/export`,
  REPORT_EXPORT_STATUS: (jobId) => `${PREFIX}/reports/exports/${jobId}`,

  // Analytics
  ANALYTICS_DASHBOARD: `${PREFIX}/analytics/dashboard`,

  // Settings
  USERS: `${PREFIX}/users`,
  ROLES: `${PREFIX}/roles`,
  PERMISSIONS: `${PREFIX}/permissions`,
  SETTINGS: `${PREFIX}/settings`,
  SETTINGS_COMPANY: `${PREFIX}/settings/company`,
  SETTINGS_FISCAL_YEAR: `${PREFIX}/settings/fiscal-year`,
  SETTINGS_TAX: `${PREFIX}/settings/tax`,
  SETTINGS_MODULES: `${PREFIX}/settings/modules`,
  SETTINGS_WHATSAPP: `${PREFIX}/settings/whatsapp`,
  SETTINGS_PRICING: `${PREFIX}/settings/pricing`,
  SETTINGS_PRINTING: `${PREFIX}/settings/printing`,

  // Payments
  PAYMENTS: `${PREFIX}/payments`,
  PAYMENT_ALLOCATIONS: (paymentId) => `${PREFIX}/payments/${paymentId}/allocations`,

  // WhatsApp message generation (no actual sending; record-only)
  SALE_INVOICE_WHATSAPP_PREVIEW: (id) => `${PREFIX}/sale-invoices/${id}/whatsapp-preview`,
  SALE_INVOICE_WHATSAPP_MARK_SENT: (id) => `${PREFIX}/sale-invoices/${id}/whatsapp-mark-sent`,

  // Legacy Access import
  IMPORT_ACCESS_PREVIEW: `${PREFIX}/imports/access/preview`,
  IMPORT_ACCESS_QUEUE: `${PREFIX}/imports/access/queue`,
  IMPORT_ACCESS_STATUS: (jobId) => `${PREFIX}/imports/access/${jobId}`,
});
