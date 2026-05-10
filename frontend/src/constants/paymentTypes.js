// Payment types for sales and purchases (docs/15, docs/27).

export const PAYMENT_TYPES = Object.freeze({
  CASH: 'cash',
  CREDIT: 'credit',
  BANK: 'bank',
  SPLIT: 'split',
});

export const PAYMENT_TYPE_LABELS = Object.freeze({
  [PAYMENT_TYPES.CASH]: 'Cash',
  [PAYMENT_TYPES.CREDIT]: 'Credit',
  [PAYMENT_TYPES.BANK]: 'Bank',
  [PAYMENT_TYPES.SPLIT]: 'Split',
});

export const PRINT_SIZES = Object.freeze({
  A4: 'A4',
  A5: 'A5',
});
