// Invoice and document statuses (docs/15 section 2).

export const INVOICE_STATUS = Object.freeze({
  DRAFT: 'draft',
  POSTED: 'posted',
  CANCELLED: 'cancelled',
});

export const INVOICE_STATUS_LABELS = Object.freeze({
  [INVOICE_STATUS.DRAFT]: 'Draft',
  [INVOICE_STATUS.POSTED]: 'Posted',
  [INVOICE_STATUS.CANCELLED]: 'Cancelled',
});

export const INVOICE_STATUS_TONE = Object.freeze({
  [INVOICE_STATUS.DRAFT]: 'muted',
  [INVOICE_STATUS.POSTED]: 'success',
  [INVOICE_STATUS.CANCELLED]: 'danger',
});
