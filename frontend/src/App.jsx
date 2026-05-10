// App - top-level provider tree.
//   QueryClientProvider gives every page access to TanStack Query.
//   RouterProvider wires the route table to the URL.

import { QueryClientProvider } from '@tanstack/react-query';
import { RouterProvider } from 'react-router-dom';
import { queryClient } from '@config/queryClient';
import { router } from '@/router/router.jsx';

export default function App() {
  return (
    <QueryClientProvider client={queryClient}>
      <RouterProvider router={router} />
    </QueryClientProvider>
  );
}
