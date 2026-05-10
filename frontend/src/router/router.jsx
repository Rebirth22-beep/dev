// React Router instance.

import { createBrowserRouter } from 'react-router-dom';
import { buildRouteObjects } from './routes.jsx';

export const router = createBrowserRouter(buildRouteObjects());
