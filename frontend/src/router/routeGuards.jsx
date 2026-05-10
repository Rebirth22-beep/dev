// Route guards - protect authenticated and permission-restricted routes.
// Backend enforces actual security; these guards only redirect or hide UI.

import { Navigate, useLocation } from 'react-router-dom';
import { useAuth } from '@hooks/useAuth';
import { ROUTES } from '@constants/routes';

export function AuthGuard({ children }) {
  const { isAuthenticated } = useAuth();
  const location = useLocation();
  if (!isAuthenticated) {
    return <Navigate to={ROUTES.LOGIN} replace state={{ from: location }} />;
  }
  return children;
}

export function GuestGuard({ children }) {
  const { isAuthenticated } = useAuth();
  if (isAuthenticated) {
    return <Navigate to={ROUTES.DASHBOARD} replace />;
  }
  return children;
}

export function PermissionGuard({ permissionKey, children, fallback = null }) {
  const { hasPermission } = useAuth();
  if (!hasPermission(permissionKey)) {
    return fallback;
  }
  return children;
}
