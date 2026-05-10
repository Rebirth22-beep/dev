// Frontend route paths.
// Rule (docs/06, docs/28): every route lives in this one file.
// Pages, sidebar nav, route guards, and tests must import paths from here.

export const ROUTES = Object.freeze({
  // Public
  LOGIN: '/login',
  FORGOT_PASSWORD: '/forgot-password',

  // Dashboard
  DASHBOARD: '/dashboard',

  // Trading
  SALES_INVOICES: '/sales-invoices',
  SALES_INVOICE_NEW: '/sales-invoices/new',
  SALES_INVOICE_EDIT: '/sales-invoices/:id/edit',

  PURCHASE_ENTRY: '/purchase-entry',
  PURCHASE_ENTRY_NEW: '/purchase-entry/new',
  PURCHASE_ENTRY_EDIT: '/purchase-entry/:id/edit',

  SALES_RETURNS: '/sales-returns',
  SALES_RETURN_NEW: '/sales-returns/new',

  PURCHASE_RETURNS: '/purchase-returns',
  PURCHASE_RETURN_NEW: '/purchase-returns/new',

  // Parties
  CUSTOMERS: '/customers',
  CUSTOMER_NEW: '/customers/new',
  CUSTOMER_EDIT: '/customers/:id/edit',
  CUSTOMER_LEDGER: '/customers/:id/ledger',

  SUPPLIERS: '/suppliers',
  SUPPLIER_NEW: '/suppliers/new',
  SUPPLIER_EDIT: '/suppliers/:id/edit',
  SUPPLIER_LEDGER: '/suppliers/:id/ledger',

  PARTY_LEDGER: '/party-ledger',
  WORKER_KHATA: '/worker-khata',

  PARTNERS: '/partners',
  PARTNER_NEW: '/partners/new',
  PARTNER_EDIT: '/partners/:id/edit',
  PARTNER_LEDGER: '/partners/:id/ledger',

  // Stock
  PRODUCTS: '/products',
  PRODUCT_NEW: '/products/new',
  PRODUCT_EDIT: '/products/:id/edit',
  BATCHES: '/batches',
  STOCK_ALERTS: '/stock-alerts',
  STOCK_ADJUSTMENTS: '/stock-adjustments',
  STOCK_ADJUSTMENT_NEW: '/stock-adjustments/new',

  // Accounts
  ACCOUNTS: '/accounts',
  GENERAL_LEDGER: '/accounts/general-ledger',
  TRIAL_BALANCE: '/accounts/trial-balance',
  PROFIT_LOSS: '/accounts/profit-loss',
  BALANCE_SHEET: '/accounts/balance-sheet',
  CASH_FLOW: '/accounts/cash-flow',

  // Reports
  REPORTS: '/reports',
  REPORTS_ANALYTICS: '/reports/analytics',

  // Settings
  SETTINGS: '/settings',
});

// Helpers to fill route parameters at runtime.
// Use these instead of string concatenation in pages.
export function buildRoute(template, params = {}) {
  return Object.entries(params).reduce(
    (acc, [key, value]) => acc.replace(`:${key}`, encodeURIComponent(String(value))),
    template,
  );
}
