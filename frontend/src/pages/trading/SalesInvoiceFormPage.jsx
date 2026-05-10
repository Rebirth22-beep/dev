// Create a new sales invoice.
// The user fills in a header (customer, date, payment type) and
// adds line items (product, qty, price, discount, tax).
// Totals are calculated live in the browser. On save the backend
// re-calculates everything server-side using integer paisas.

import { useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { ROUTES } from '@constants/routes.js';
import { saleInvoiceService } from '@services/saleInvoiceService.js';
import { lookupService } from '@services/lookupService.js';

// ── Helpers ──────────────────────────────────────────────────────────────────

// Convert rupees string → paisas integer for the API payload.
function rupeesToPaisas(rupees) {
  return Math.round((parseFloat(rupees) || 0) * 100);
}

// Format paisas number → "Rs 1,234.56" for display.
function formatRupees(paisas) {
  return 'Rs ' + (paisas / 100).toLocaleString('en-PK', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
}

// Returns an empty line object with a local key for React.
function emptyLine() {
  return {
    _key:             Date.now() + Math.random(),
    product_id:       '',
    quantity:         '1',
    unit_price:       '0',  // displayed in rupees
    discount:         '0',  // displayed in rupees
    tax:              '0',  // displayed in rupees
  };
}

// Today's date in YYYY-MM-DD format.
function todayString() {
  return new Date().toISOString().slice(0, 10);
}

// ── Component ─────────────────────────────────────────────────────────────────

export default function SalesInvoiceFormPage() {
  const navigate = useNavigate();

  // ── Form header state
  const [customerId, setCustomerId]       = useState('');
  const [invoiceDate, setInvoiceDate]     = useState(todayString);
  const [paymentType, setPaymentType]     = useState('cash');
  const [season, setSeason]               = useState('none');
  const [billBookNumber, setBillBookNumber] = useState('');

  // ── Line items state
  const [lines, setLines] = useState([emptyLine()]);

  // ── Lookup data for dropdowns
  const [customers, setCustomers] = useState([]);
  const [products, setProducts]   = useState([]);

  // ── UI state
  const [saving, setSaving]   = useState(false);
  const [error, setError]     = useState('');
  const [fieldErrors, setFieldErrors] = useState({});

  // Load customers and products once on mount.
  useEffect(() => {
    lookupService.customers().then(setCustomers).catch(() => {});
    lookupService.products().then(setProducts).catch(() => {});
  }, []);

  // ── Computed totals (derived from lines, never stored in state)
  const totals = useMemo(() => {
    let subtotal = 0;
    let discount = 0;
    let tax      = 0;

    for (const line of lines) {
      const qty       = parseFloat(line.quantity)     || 0;
      const unitPrice = parseFloat(line.unit_price)   || 0;
      const disc      = parseFloat(line.discount)     || 0;
      const taxAmt    = parseFloat(line.tax)          || 0;

      subtotal += qty * unitPrice;
      discount += disc;
      tax      += taxAmt;
    }

    const taxable = subtotal - discount;
    const total   = taxable + tax;

    return { subtotal, discount, taxable, tax, total };
  }, [lines]);

  // ── Line item helpers

  function addLine() {
    setLines(prev => [...prev, emptyLine()]);
  }

  function removeLine(key) {
    setLines(prev => prev.filter(l => l._key !== key));
  }

  function updateLine(key, field, value) {
    setLines(prev => prev.map(l => l._key === key ? { ...l, [field]: value } : l));
  }

  // When user picks a product, auto-fill unit price from default_sale_price.
  function handleProductChange(key, productId) {
    const product = products.find(p => String(p.id) === String(productId));
    setLines(prev => prev.map(l => {
      if (l._key !== key) return l;
      return {
        ...l,
        product_id: productId,
        unit_price: product
          ? String((product.default_sale_price_paisas / 100).toFixed(2))
          : '0',
      };
    }));
  }

  // ── Submit

  async function handleSubmit(e) {
    e.preventDefault();
    setError('');
    setFieldErrors({});

    const validLines = lines.filter(l => l.product_id !== '');
    if (validLines.length === 0) {
      setError('Add at least one product line before saving.');
      return;
    }

    setSaving(true);
    try {
      await saleInvoiceService.create({
        customer_id:      customerId ? parseInt(customerId) : null,
        invoice_date:     invoiceDate,
        payment_type:     paymentType,
        season:           season,
        bill_book_number: billBookNumber || null,
        lines: validLines.map(l => ({
          product_id:         parseInt(l.product_id),
          quantity:           parseFloat(l.quantity),
          unit_price_paisas:  rupeesToPaisas(l.unit_price),
          discount_paisas:    rupeesToPaisas(l.discount),
          tax_paisas:         rupeesToPaisas(l.tax),
        })),
      });
      navigate(ROUTES.SALES_INVOICES);
    } catch (err) {
      // err.errors comes from the axios response interceptor.
      if (err.errors && Object.keys(err.errors).length > 0) {
        setFieldErrors(err.errors);
      }
      setError(err.message || 'Failed to save invoice. Please check the form and try again.');
    } finally {
      setSaving(false);
    }
  }

  // ── Render

  return (
    <div className="space-y-5">

      {/* Page header */}
      <div className="flex items-center gap-3">
        <button
          type="button"
          onClick={() => navigate(ROUTES.SALES_INVOICES)}
          className="text-sm text-[var(--color-muted-foreground)] hover:underline"
        >
          ← Back
        </button>
        <h1 className="text-xl font-semibold">New Sale Invoice</h1>
      </div>

      <form onSubmit={handleSubmit} className="space-y-5">

        {/* Error banner */}
        {error && (
          <div className="rounded-[var(--radius-md)] border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {error}
          </div>
        )}

        {/* Invoice header card */}
        <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-5">
          <h2 className="mb-4 text-sm font-semibold uppercase tracking-wide text-[var(--color-muted-foreground)]">
            Invoice Details
          </h2>
          <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {/* Customer */}
            <div className="flex flex-col gap-1">
              <label className="text-sm font-medium">Customer</label>
              <select
                value={customerId}
                onChange={e => setCustomerId(e.target.value)}
                className="rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-3 py-2 text-sm"
              >
                <option value="">— Walk-in / no customer —</option>
                {customers.map(c => (
                  <option key={c.id} value={c.id}>{c.name}</option>
                ))}
              </select>
            </div>

            {/* Invoice date */}
            <div className="flex flex-col gap-1">
              <label className="text-sm font-medium">Invoice Date <span className="text-red-500">*</span></label>
              <input
                type="date"
                required
                value={invoiceDate}
                onChange={e => setInvoiceDate(e.target.value)}
                className="rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-3 py-2 text-sm"
              />
            </div>

            {/* Payment type */}
            <div className="flex flex-col gap-1">
              <label className="text-sm font-medium">Payment Type <span className="text-red-500">*</span></label>
              <select
                required
                value={paymentType}
                onChange={e => setPaymentType(e.target.value)}
                className="rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-3 py-2 text-sm"
              >
                <option value="cash">Cash</option>
                <option value="credit">Credit</option>
                <option value="split">Split</option>
              </select>
            </div>

            {/* Season */}
            <div className="flex flex-col gap-1">
              <label className="text-sm font-medium">Season</label>
              <select
                value={season}
                onChange={e => setSeason(e.target.value)}
                className="rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-3 py-2 text-sm"
              >
                <option value="none">None</option>
                <option value="kharif">Kharif</option>
                <option value="rabi">Rabi</option>
                <option value="summer">Summer</option>
                <option value="winter">Winter</option>
              </select>
            </div>

            {/* Bill book number */}
            <div className="flex flex-col gap-1">
              <label className="text-sm font-medium">Bill Book #</label>
              <input
                type="text"
                maxLength={50}
                value={billBookNumber}
                onChange={e => setBillBookNumber(e.target.value)}
                placeholder="Optional"
                className="rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-3 py-2 text-sm"
              />
            </div>
          </div>
        </div>

        {/* Line items card */}
        <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-5">
          <h2 className="mb-4 text-sm font-semibold uppercase tracking-wide text-[var(--color-muted-foreground)]">
            Line Items
          </h2>

          {/* Lines validation error */}
          {fieldErrors['lines'] && (
            <p className="mb-3 text-sm text-red-600">{fieldErrors['lines'][0]}</p>
          )}

          <div className="overflow-x-auto">
            <table className="w-full text-sm">
              <thead>
                <tr className="border-b border-[var(--color-border)] text-left text-xs uppercase tracking-wide text-[var(--color-muted-foreground)]">
                  <th className="pb-2 pr-3">Product</th>
                  <th className="pb-2 pr-3 w-24">Qty</th>
                  <th className="pb-2 pr-3 w-32">Unit Price (Rs)</th>
                  <th className="pb-2 pr-3 w-28">Discount (Rs)</th>
                  <th className="pb-2 pr-3 w-28">Tax (Rs)</th>
                  <th className="pb-2 pr-3 w-32 text-right">Line Total</th>
                  <th className="pb-2 w-8"></th>
                </tr>
              </thead>
              <tbody>
                {lines.map((line, index) => {
                  const qty   = parseFloat(line.quantity)   || 0;
                  const price = parseFloat(line.unit_price) || 0;
                  const disc  = parseFloat(line.discount)   || 0;
                  const tax   = parseFloat(line.tax)        || 0;
                  const lineTotal = qty * price - disc + tax;

                  return (
                    <tr key={line._key} className="border-b border-[var(--color-border)] last:border-0">
                      <td className="py-2 pr-3">
                        <select
                          value={line.product_id}
                          onChange={e => handleProductChange(line._key, e.target.value)}
                          className="w-full rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-2 py-1.5 text-sm"
                        >
                          <option value="">— Select product —</option>
                          {products.map(p => (
                            <option key={p.id} value={p.id}>
                              {p.name} {p.unit ? `(${p.unit})` : ''}
                            </option>
                          ))}
                        </select>
                        {fieldErrors[`lines.${index}.product_id`] && (
                          <p className="mt-0.5 text-xs text-red-500">
                            {fieldErrors[`lines.${index}.product_id`][0]}
                          </p>
                        )}
                      </td>
                      <td className="py-2 pr-3">
                        <input
                          type="number"
                          min="0.001"
                          step="0.001"
                          value={line.quantity}
                          onChange={e => updateLine(line._key, 'quantity', e.target.value)}
                          className="w-full rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-2 py-1.5 text-sm tabular-nums"
                        />
                      </td>
                      <td className="py-2 pr-3">
                        <input
                          type="number"
                          min="0"
                          step="0.01"
                          value={line.unit_price}
                          onChange={e => updateLine(line._key, 'unit_price', e.target.value)}
                          className="w-full rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-2 py-1.5 text-sm tabular-nums"
                        />
                      </td>
                      <td className="py-2 pr-3">
                        <input
                          type="number"
                          min="0"
                          step="0.01"
                          value={line.discount}
                          onChange={e => updateLine(line._key, 'discount', e.target.value)}
                          className="w-full rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-2 py-1.5 text-sm tabular-nums"
                        />
                      </td>
                      <td className="py-2 pr-3">
                        <input
                          type="number"
                          min="0"
                          step="0.01"
                          value={line.tax}
                          onChange={e => updateLine(line._key, 'tax', e.target.value)}
                          className="w-full rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-2 py-1.5 text-sm tabular-nums"
                        />
                      </td>
                      <td className="py-2 pr-3 text-right tabular-nums font-medium">
                        {lineTotal >= 0 ? formatRupees(lineTotal * 100) : '—'}
                      </td>
                      <td className="py-2">
                        {lines.length > 1 && (
                          <button
                            type="button"
                            onClick={() => removeLine(line._key)}
                            className="text-[var(--color-muted-foreground)] hover:text-red-500"
                            title="Remove line"
                          >
                            ✕
                          </button>
                        )}
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>

          <button
            type="button"
            onClick={addLine}
            className="mt-3 text-sm font-medium text-blue-600 hover:underline"
          >
            + Add Line
          </button>
        </div>

        {/* Totals + submit */}
        <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

          {/* Totals summary */}
          <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-4 text-sm w-full max-w-xs space-y-1.5">
            <div className="flex justify-between text-[var(--color-muted-foreground)]">
              <span>Subtotal</span>
              <span className="tabular-nums">{formatRupees(totals.subtotal * 100)}</span>
            </div>
            <div className="flex justify-between text-[var(--color-muted-foreground)]">
              <span>Discount</span>
              <span className="tabular-nums">− {formatRupees(totals.discount * 100)}</span>
            </div>
            <div className="flex justify-between text-[var(--color-muted-foreground)]">
              <span>Taxable</span>
              <span className="tabular-nums">{formatRupees(totals.taxable * 100)}</span>
            </div>
            <div className="flex justify-between text-[var(--color-muted-foreground)]">
              <span>Tax</span>
              <span className="tabular-nums">+ {formatRupees(totals.tax * 100)}</span>
            </div>
            <div className="flex justify-between border-t border-[var(--color-border)] pt-1.5 font-semibold">
              <span>Total</span>
              <span className="tabular-nums">{formatRupees(totals.total * 100)}</span>
            </div>
          </div>

          {/* Action buttons */}
          <div className="flex gap-3">
            <button
              type="button"
              onClick={() => navigate(ROUTES.SALES_INVOICES)}
              className="rounded-[var(--radius-md)] border border-[var(--color-border)] px-4 py-2 text-sm hover:bg-[var(--color-surface)]"
            >
              Discard
            </button>
            <button
              type="submit"
              disabled={saving}
              className="rounded-[var(--radius-md)] bg-[var(--color-primary)] px-6 py-2 text-sm font-medium text-white hover:opacity-90 disabled:opacity-60"
            >
              {saving ? 'Saving…' : 'Save as Draft'}
            </button>
          </div>
        </div>
      </form>
    </div>
  );
}
