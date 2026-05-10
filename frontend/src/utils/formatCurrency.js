// Format paisas as a rupees display string.
// Use this at the UI edge only. Never store the formatted string.

import { paisasToRupees } from './money.js';

const DEFAULT_FORMATTER = new Intl.NumberFormat('en-PK', {
  style: 'currency',
  currency: 'PKR',
  minimumFractionDigits: 2,
  maximumFractionDigits: 2,
});

const PLAIN_FORMATTER = new Intl.NumberFormat('en-PK', {
  minimumFractionDigits: 2,
  maximumFractionDigits: 2,
});

/**
 * Format paisas as "Rs 1,250.00".
 * @param {number} paisas integer paisas
 * @param {{ withSymbol?: boolean }} options if false, returns plain number string
 */
export function formatCurrency(paisas, options = {}) {
  const { withSymbol = true } = options;
  const rupees = paisasToRupees(paisas);
  if (withSymbol) {
    // Replace browser-default "PKR" prefix with the friendlier "Rs".
    return DEFAULT_FORMATTER.format(rupees).replace(/^PKR\s?/, 'Rs ');
  }
  return PLAIN_FORMATTER.format(rupees);
}
