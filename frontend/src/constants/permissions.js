// Permission keys used by route guards, UI visibility, and feature toggles.
// Backend policies are the source of truth; the frontend uses these only
// to hide controls a user cannot use (docs/08, SKILL.md).

export const PERMISSIONS = Object.freeze({
  // Sales
  SALES_VIEW: 'sales.view',
  SALES_CREATE: 'sales.create',
  SALES_POST: 'sales.post',
  SALES_CANCEL: 'sales.cancel',
  SALES_EXPORT: 'sales.export',

  // Purchases
  PURCHASES_VIEW: 'purchases.view',
  PURCHASES_CREATE: 'purchases.create',
  PURCHASES_POST: 'purchases.post',
  PURCHASES_CANCEL: 'purchases.cancel',

  // Returns
  SALES_RETURN_CREATE: 'sales_return.create',
  PURCHASE_RETURN_CREATE: 'purchase_return.create',

  // Stock
  STOCK_VIEW: 'stock.view',
  STOCK_ADJUST: 'stock.adjust',
  STOCK_BATCH_OVERRIDE: 'stock.batch_override',

  // Parties
  PARTIES_VIEW: 'parties.view',
  PARTIES_MANAGE: 'parties.manage',
  PARTY_LEDGER_VIEW: 'parties.ledger_view',

  // Workers
  WORKERS_VIEW: 'workers.view',
  WORKERS_MANAGE: 'workers.manage',

  // Partners
  PARTNERS_VIEW: 'partners.view',
  PARTNERS_MANAGE: 'partners.manage',

  // Reports
  REPORTS_VIEW: 'reports.view',
  REPORTS_FINANCIAL: 'reports.financial',
  REPORTS_PROFIT: 'reports.profit',
  REPORTS_EXPORT: 'reports.export',

  // Settings
  SETTINGS_VIEW: 'settings.view',
  SETTINGS_MANAGE: 'settings.manage',
  USERS_MANAGE: 'users.manage',

  // Operations
  BACKUP_RUN: 'operations.backup_run',
  RESTORE_RUN: 'operations.restore_run',
  IMPORT_RUN: 'operations.import_run',
});
