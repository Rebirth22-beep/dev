import { Link } from 'react-router-dom';
import { ROUTES } from '@constants/routes';

export default function NotFoundPage() {
  return (
    <div className="min-h-screen flex items-center justify-center p-6">
      <div className="text-center space-y-2">
        <h1 className="text-2xl font-semibold">Page not found</h1>
        <p className="text-sm text-[var(--color-muted-foreground)]">
          The page you tried to open does not exist.
        </p>
        <Link to={ROUTES.DASHBOARD} className="text-[var(--color-primary)] underline">
          Go to dashboard
        </Link>
      </div>
    </div>
  );
}
