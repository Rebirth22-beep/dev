// Lazy route imports - heavy modules load on demand (docs/28).

import { lazy } from 'react';

export const LoginPage = lazy(() => import('@pages/auth/LoginPage.jsx'));
export const ForgotPasswordPage = lazy(() => import('@pages/auth/ForgotPasswordPage.jsx'));

export const DashboardPage = lazy(() => import('@pages/dashboard/DashboardPage.jsx'));

export const SalesInvoicePage = lazy(() => import('@pages/trading/SalesInvoicePage.jsx'));
export const SalesInvoiceFormPage = lazy(() => import('@pages/trading/SalesInvoiceFormPage.jsx'));
export const PurchaseEntryPage = lazy(() => import('@pages/trading/PurchaseEntryPage.jsx'));

export const CustomersPage = lazy(() => import('@pages/parties/CustomersPage.jsx'));
export const SuppliersPage = lazy(() => import('@pages/parties/SuppliersPage.jsx'));

export const ProductsPage = lazy(() => import('@pages/stock/ProductsPage.jsx'));

export const ReportsPage = lazy(() => import('@pages/reports/ReportsPage.jsx'));

export const SettingsPage = lazy(() => import('@pages/settings/SettingsPage.jsx'));

export const NotFoundPage = lazy(() => import('@pages/NotFoundPage.jsx'));
