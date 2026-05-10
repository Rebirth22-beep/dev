// Role identifiers used by guards, sidebar visibility, and tests.
// Backend is the source of truth for security; frontend role checks
// only hide UI (docs/08, SKILL.md section 9).

export const ROLES = Object.freeze({
  ADMIN: 'admin',
  SALESMAN: 'salesman',
  ACCOUNTANT: 'accountant',
});

export const ROLE_LABELS = Object.freeze({
  [ROLES.ADMIN]: 'Admin',
  [ROLES.SALESMAN]: 'Salesman',
  [ROLES.ACCOUNTANT]: 'Accountant',
});

export const ALL_ROLES = Object.values(ROLES);
