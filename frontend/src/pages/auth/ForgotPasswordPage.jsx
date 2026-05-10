// Forgot password placeholder. Real flow added in a later release.

import { Link } from 'react-router-dom';
import { ROUTES } from '@constants/routes';

export default function ForgotPasswordPage() {
  return (
    <div className="min-h-screen flex items-center justify-center p-6">
      <div className="max-w-sm space-y-3 text-sm text-[var(--color-muted-foreground)] text-center">
        <h1 className="text-lg font-semibold text-[var(--color-foreground)]">Forgot password</h1>
        <p>This flow is planned for a later release. Please contact your admin.</p>
        <Link to={ROUTES.LOGIN} className="text-[var(--color-primary)] underline">
          Back to login
        </Link>
      </div>
    </div>
  );
}
