// Money helpers.
//
// Project rule (SKILL.md, docs/04):
//   - Money is stored as integer paisas in the database.
//   - The frontend displays rupees only at UI, print, report, and export edges.
//   - Never round paisa values when sending them to the backend.
//   - Never store rupee-formatted strings in money columns.
//
// 1 rupee = 100 paisas.

const PAISAS_PER_RUPEE = 100;

/** Convert integer paisas to a rupees number with two-decimal precision. */
export function paisasToRupees(paisas) {
  if (paisas === null || paisas === undefined || paisas === '') return 0;
  const value = Number(paisas);
  if (!Number.isFinite(value)) return 0;
  return Math.round(value) / PAISAS_PER_RUPEE;
}

/** Convert a rupees number/string to integer paisas. Use before sending to backend. */
export function rupeesToPaisas(rupees) {
  if (rupees === null || rupees === undefined || rupees === '') return 0;
  const value = Number(rupees);
  if (!Number.isFinite(value)) return 0;
  // Round to nearest paisa to avoid floating point creep (e.g. 19.999999).
  return Math.round(value * PAISAS_PER_RUPEE);
}

/** Add two paisa values safely (integer math). */
export function addPaisas(a, b) {
  return Math.round(Number(a) || 0) + Math.round(Number(b) || 0);
}

/** Subtract paisas (a - b) safely. */
export function subtractPaisas(a, b) {
  return Math.round(Number(a) || 0) - Math.round(Number(b) || 0);
}
