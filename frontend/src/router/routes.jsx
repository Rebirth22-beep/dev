// Route table - each ROUTES path maps to a page element here.
// Pages are lazy-loaded; the AppShell wraps protected routes.

import { Navigate } from 'react-router-dom';
import { ROUTES } from '@constants/routes';
import { AuthGuard, GuestGuard } from './routeGuards.jsx';
import { AppShell } from '@components/layout/AppShell.jsx';
import {
  LoginPage,
  ForgotPasswordPage,
  DashboardPage,
  SalesInvoicePage,
  SalesInvoiceFormPage,
  PurchaseEntryPage,
  CustomersPage,
  SuppliersPage,
  ProductsPage,
  ReportsPage,
  SettingsPage,
  NotFoundPage,
} from './lazyRoutes.jsx';

export function buildRouteObjects() {
  return [
    {
      path: '/',
      element: <Navigate to={ROUTES.DASHBOARD} replace />,
    },
    {
      path: ROUTES.LOGIN,
      element: (
        <GuestGuard>
          <LoginPage />
        </GuestGuard>
      ),
    },
    {
      path: ROUTES.FORGOT_PASSWORD,
      element: (
        <GuestGuard>
          <ForgotPasswordPage />
        </GuestGuard>
      ),
    },
    {
      element: (
        <AuthGuard>
          <AppShell />
        </AuthGuard>
      ),
      children: [
        { path: ROUTES.DASHBOARD, element: <DashboardPage /> },
        { path: ROUTES.SALES_INVOICES, element: <SalesInvoicePage /> },
        { path: ROUTES.SALES_INVOICE_NEW, element: <SalesInvoiceFormPage /> },
        { path: ROUTES.PURCHASE_ENTRY, element: <PurchaseEntryPage /> },
        { path: ROUTES.CUSTOMERS, element: <CustomersPage /> },
        { path: ROUTES.SUPPLIERS, element: <SuppliersPage /> },
        { path: ROUTES.PRODUCTS, element: <ProductsPage /> },
        { path: ROUTES.REPORTS, element: <ReportsPage /> },
        { path: ROUTES.SETTINGS, element: <SettingsPage /> },
      ],
    },
    {
      path: '*',
      element: <NotFoundPage />,
    },
  ];
}
