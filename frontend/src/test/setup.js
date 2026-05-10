// Vitest setup - runs before every test file.
// Adds @testing-library/jest-dom matchers and starts MSW (Mock Service Worker)
// so service tests can mock backend responses without a real server.

import '@testing-library/jest-dom/vitest';
import { afterAll, afterEach, beforeAll } from 'vitest';

// MSW server is created in src/test/msw/server.js when those tests are added.
// Stub here is intentionally light so this file works before MSW handlers exist.
let server = null;

beforeAll(async () => {
  try {
    const mod = await import('./msw/server.js');
    server = mod.server;
    server?.listen({ onUnhandledRequest: 'error' });
  } catch {
    // No MSW handlers yet - that is fine for the initial scaffold.
  }
});

afterEach(() => {
  server?.resetHandlers();
});

afterAll(() => {
  server?.close();
});
