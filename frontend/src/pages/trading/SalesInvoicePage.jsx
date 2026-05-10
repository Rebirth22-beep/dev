// Sales invoice list page.
// Shows all invoices with filters for status and date range.
// From here the user can post, cancel, or open a new invoice form.

import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { ROUTES } from '@constants/routes.js';
import { saleInvoiceService } from '@services/saleInvoiceService.js';

// ── Helpers ──────────────────────────────────────────────────────────────────

function formatRupees(paisas) {
  return 'Rs ' + (paisas / 100).toLocaleString('en-PK', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
}

const STATUS_STYLES = {
  draft:     'bg-yellow-100 text-yellow-800',
  posted:    'bg-green-100  text-green-800',
  cancelled: 'bg-red-100    text-red-700',
};

// ── Component ─────────────────────────────────────────────────────────────────

export default function SalesInvoicePage() {
  const [invoices, setInvoices]         = useState([]);
  const [meta, setMeta]                 = useState(null);
  const [page, setPage]                 = useState(1);
  const [statusFilter, setStatusFilter] = useState('');
  const [fromDate, setFromDate]         = useState('');
  const [toDate, setToDate]             = useState('');
  const [loading, setLoading]           = useState(false);
  const [actionError, setActionError]   = useState('');

  // Load invoices whenever filters or page change.
  useEffect(() => {
    let cancelled = false;

    async function load() {
      setLoading(true);
      setActionError('');
      try {
        const result = await saleInvoiceService.list({
          status:   statusFilter || undefined,
          from:     fromDate     || undefined,
          to:       toDate       || undefined,
          page,
          per_page: 20,
        });
        if (!cancelled) {
          setInvoices(result.data ?? []);
          setMeta(result.meta ?? null);
        }
      } catch {
        if (!cancelled) setActionError('Failed to load invoices. Is the backend running?');
      } finally {
        if (!cancelled) setLoading(false);
      }
    }

    load();
    return () => { cancelled = true; };
  }, [statusFilter, fromDate, toDate, page]);

  async function handlePost(id) {
    if (!window.confirm('Post this invoice? This will lock it and record stock movements.')) return;
    setActionError('');
    try {
      const updated = await saleInvoiceService.post(id);
      setInvoices(prev => prev.map(inv => inv.id === updated.id ? updated : inv));
    } catch (err) {
      setActionError(err.message || 'Failed to post invoice.');
    }
  }

  async function handleCancel(id) {
    if (!window.confirm('Cancel this invoice? This will reverse all stock movements.')) return;
    setActionError('');
    try {
      const updated = await saleInvoiceService.cancel(id);
      setInvoices(prev => prev.map(inv => inv.id === updated.id ? updated : inv));
    } catch (err) {
      setActionError(err.message || 'Failed to cancel invoice.');
    }
  }

  return (
    <div className="space-y-4">

      {/* Page header */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-xl font-semibold">Sales Invoices</h1>
          <p className="text-sm text-[var(--color-muted-foreground)]">
            Create, post, and manage sale invoices.
          </p>
        </div>
        <Link
          to={ROUTES.SALES_INVOICE_NEW}
          className="rounded-[var(--radius-md)] bg-[var(--color-primary)] px-4 py-2 text-sm font-medium text-white hover:opacity-90"
        >
          + New Invoice
        </Link>
      </div>

      {/* Filters */}
      <div className="flex flex-wrap gap-3 rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)] p-3">
        <div className="flex flex-col gap-1">
          <label className="text-xs text-[var(--color-muted-foreground)]">Status</label>
          <select
            value={statusFilter}
            onChange={e => { setStatusFilter(e.target.value); setPage(1); }}
            className="rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-2 py-1 text-sm"
          >
            <option value="">All</option>
            <option value="draft">Draft</option>
            <option value="posted">Posted</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
        <div className="flex flex-col gap-1">
          <label className="text-xs text-[var(--color-muted-foreground)]">From</label>
          <input
            type="date"
            value={fromDate}
            onChange={e => { setFromDate(e.target.value); setPage(1); }}
            className="rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-2 py-1 text-sm"
          />
        </div>
        <div className="flex flex-col gap-1">
          <label className="text-xs text-[var(--color-muted-foreground)]">To</label>
          <input
            type="date"
            value={toDate}
            onChange={e => { setToDate(e.target.value); setPage(1); }}
            className="rounded border border-[var(--color-border)] bg-[var(--color-surface)] px-2 py-1 text-sm"
          />
        </div>
      </div>

      {/* Action error */}
      {actionError && (
        <div className="rounded-[var(--radius-md)] border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-700">
          {actionError}
        </div>
      )}

      {/* Table */}
      <div className="rounded-[var(--radius-md)] border border-[var(--color-border)] bg-[var(--color-surface-elevated)]">
        {loading ? (
          <p className="p-6 text-sm text-[var(--color-muted-foreground)]">Loading…</p>
        ) : invoices.length === 0 ? (
          <p className="p-6 text-sm text-[var(--color-muted-foreground)]">
            No invoices found. Click <strong>+ New Invoice</strong> to create one.
          </p>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-sm">
              <thead>
                <tr className="border-b border-[var(--color-border)] text-left text-xs uppercase tracking-wide text-[var(--color-muted-foreground)]">
                  <th className="px-4 py-3">Invoice #</th>
                  <th className="px-4 py-3">Date</th>
                  <th className="px-4 py-3">Customer</th>
                  <th className="px-4 py-3">Payment</th>
                  <th className="px-4 py-3 text-right">Total</th>
                  <th className="px-4 py-3">Status</th>
                  <th className="px-4 py-3">Actions</th>
                </tr>
              </thead>
              <tbody>
                {invoices.map(inv => (
                  <tr
                    key={inv.id}
                    className="border-b border-[var(--color-border)] last:border-0 hover:bg-[var(--color-surface)]"
                  >
                    <td className="px-4 py-3 font-mono font-medium">{inv.invoice_number}</td>
                    <td className="px-4 py-3 tabular-nums">{inv.invoice_date}</td>
                    <td className="px-4 py-3">{inv.customer?.name ?? '—'}</td>
                    <td className="px-4 py-3 capitalize">{inv.payment_type}</td>
                    <td className="px-4 py-3 text-right tabular-nums font-medium">
                      {formatRupees(inv.total_paisas)}
                    </td>
                    <td className="px-4 py-3">
                      <span className={`rounded px-2 py-0.5 text-xs font-medium capitalize ${STATUS_STYLES[inv.status] ?? ''}`}>
                        {inv.status}
                      </span>
                    </td>
                    <td className="px-4 py-3">
                      <div className="flex gap-2">
                        {inv.status === 'draft' && (
                          <button
                            onClick={() => handlePost(inv.id)}
                            className="text-xs font-medium text-blue-600 hover:underline"
                          >
                            Post
                          </button>
                        )}
                        {inv.status === 'posted' && (
                          <button
                            onClick={() => handleCancel(inv.id)}
                            className="text-xs font-medium text-red-600 hover:underline"
                          >
                            Cancel
                          </button>
                        )}
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>

      {/* Pagination */}
      {meta && meta.last_page > 1 && (
        <div className="flex items-center justify-between text-sm text-[var(--color-muted-foreground)]">
          <span>
            Showing {meta.from}–{meta.to} of {meta.total}
          </span>
          <div className="flex gap-2">
            <button
              disabled={page <= 1}
              onClick={() => setPage(p => p - 1)}
              className="rounded border border-[var(--color-border)] px-3 py-1 disabled:opacity-40"
            >
              Previous
            </button>
            <button
              disabled={page >= meta.last_page}
              onClick={() => setPage(p => p + 1)}
              className="rounded border border-[var(--color-border)] px-3 py-1 disabled:opacity-40"
            >
              Next
            </button>
          </div>
        </div>
      )}
    </div>
  );
}
