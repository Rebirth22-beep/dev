// Date formatting helpers for the ERP.
// All UI dates use the same format unless a specific report requires otherwise.

import { format, parseISO, isValid } from 'date-fns';

const DEFAULT_DATE_FORMAT = 'dd MMM yyyy';
const DEFAULT_DATETIME_FORMAT = 'dd MMM yyyy, hh:mm a';

function safeToDate(value) {
  if (!value) return null;
  if (value instanceof Date) return isValid(value) ? value : null;
  const parsed = parseISO(String(value));
  return isValid(parsed) ? parsed : null;
}

export function formatDate(value, pattern = DEFAULT_DATE_FORMAT) {
  const date = safeToDate(value);
  return date ? format(date, pattern) : '';
}

export function formatDateTime(value, pattern = DEFAULT_DATETIME_FORMAT) {
  const date = safeToDate(value);
  return date ? format(date, pattern) : '';
}

export function toApiDate(value) {
  const date = safeToDate(value);
  return date ? format(date, 'yyyy-MM-dd') : '';
}
