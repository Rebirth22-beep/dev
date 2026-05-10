<?php

declare(strict_types=1);

namespace App\Services\SaleInvoice;

use App\Enums\InvoiceStatus;
use App\Enums\MovementType;
use App\Enums\PaymentType;
use App\Exceptions\BusinessException;
use App\Models\Customer;
use App\Models\FiscalYear;
use App\Models\ProductBatch;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceLine;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * All business logic for sale invoices lives here.
 * Controllers call this service and handle only HTTP concerns.
 *
 * Money rule: every amount stored in the database is in paisas (integer).
 * The service receives paisas from the request layer and stores paisas.
 * The frontend converts rupees to paisas before sending.
 */
final class SaleInvoiceService
{
    /**
     * Create a new draft invoice with line items and calculated totals.
     *
     * @param  array<string,mixed>  $validated
     */
    public function create(array $validated, User $user): SaleInvoice
    {
        return DB::transaction(function () use ($validated, $user) {
            // Lock the fiscal year row so two concurrent requests cannot
            // generate the same invoice number.
            $fiscalYear = FiscalYear::query()
                ->where('is_active', true)
                ->whereNull('closed_at')
                ->lockForUpdate()
                ->first();

            if ($fiscalYear === null) {
                throw new BusinessException('No active fiscal year found. Set one up in Settings first.');
            }

            $invoice = SaleInvoice::query()->create([
                'invoice_number'   => $this->generateInvoiceNumber($fiscalYear),
                'bill_book_number' => $validated['bill_book_number'] ?? null,
                'customer_id'      => $validated['customer_id'] ?? null,
                'party_id'         => $this->resolvePartyId($validated['customer_id'] ?? null),
                'fiscal_year_id'   => $fiscalYear->id,
                'invoice_date'     => $validated['invoice_date'],
                'season'           => $validated['season'] ?? 'none',
                'payment_type'     => $validated['payment_type'],
                'status'           => InvoiceStatus::Draft,
                'subtotal_paisas'  => 0,
                'discount_paisas'  => 0,
                'taxable_paisas'   => 0,
                'tax_paisas'       => 0,
                'total_paisas'     => 0,
                'paid_paisas'      => 0,
                'balance_paisas'   => 0,
                'created_by'       => $user->id,
            ]);

            $this->syncLines($invoice, $validated['lines']);
            $this->recalculateTotals($invoice);

            return $invoice->load(['lines.product', 'customer.party']);
        });
    }

    /**
     * Post a draft invoice: records stock movements and locks the document.
     */
    public function post(SaleInvoice $invoice, User $user): SaleInvoice
    {
        if (! $invoice->status->isEditable()) {
            throw new BusinessException('Only draft invoices can be posted.');
        }

        if ($invoice->lines()->count() === 0) {
            throw new BusinessException('Cannot post an invoice with no line items.');
        }

        return DB::transaction(function () use ($invoice, $user) {
            $invoice->load('lines');

            foreach ($invoice->lines as $line) {
                $currentStock = $this->getCurrentStock($line->product_id, $line->product_batch_id);
                $balanceAfter = $currentStock - (float) $line->quantity;

                StockMovement::query()->create([
                    'product_id'       => $line->product_id,
                    'product_batch_id' => $line->product_batch_id,
                    'source_type'      => SaleInvoice::class,
                    'source_id'        => $invoice->id,
                    'movement_type'    => MovementType::Sale,
                    'quantity_in'      => 0,
                    'quantity_out'     => (float) $line->quantity,
                    'balance_after'    => max(0, $balanceAfter),
                    'movement_date'    => $invoice->invoice_date,
                    'notes'            => "Sale Invoice #{$invoice->invoice_number}",
                    'created_by'       => $user->id,
                ]);

                // Keep batch quantities in sync when a specific batch is selected.
                if ($line->product_batch_id !== null) {
                    ProductBatch::query()
                        ->where('id', $line->product_batch_id)
                        ->increment('quantity_out', (float) $line->quantity);

                    ProductBatch::query()
                        ->where('id', $line->product_batch_id)
                        ->decrement('current_quantity', (float) $line->quantity);
                }
            }

            // Cash invoices are paid in full at the counter.
            $paidPaisas   = $invoice->payment_type === PaymentType::Cash ? $invoice->total_paisas : 0;
            $balancePaisas = $invoice->total_paisas - $paidPaisas;

            $invoice->update([
                'status'       => InvoiceStatus::Posted,
                'posted_at'    => now(),
                'paid_paisas'  => $paidPaisas,
                'balance_paisas' => $balancePaisas,
            ]);

            return $invoice->fresh(['lines.product', 'customer.party']);
        });
    }

    /**
     * Cancel a posted invoice: reverses stock movements.
     */
    public function cancel(SaleInvoice $invoice, User $user): SaleInvoice
    {
        if ($invoice->status !== InvoiceStatus::Posted) {
            throw new BusinessException('Only posted invoices can be cancelled.');
        }

        return DB::transaction(function () use ($invoice, $user) {
            // Reverse batch quantities for every movement this invoice created.
            $movements = StockMovement::query()
                ->where('source_type', SaleInvoice::class)
                ->where('source_id', $invoice->id)
                ->get();

            foreach ($movements as $movement) {
                if ($movement->product_batch_id !== null) {
                    ProductBatch::query()
                        ->where('id', $movement->product_batch_id)
                        ->decrement('quantity_out', (float) $movement->quantity_out);

                    ProductBatch::query()
                        ->where('id', $movement->product_batch_id)
                        ->increment('current_quantity', (float) $movement->quantity_out);
                }
            }

            // Remove the movements; the cancellation itself is the audit trail.
            StockMovement::query()
                ->where('source_type', SaleInvoice::class)
                ->where('source_id', $invoice->id)
                ->delete();

            $invoice->update([
                'status'       => InvoiceStatus::Cancelled,
                'cancelled_at' => now(),
            ]);

            return $invoice->fresh(['lines.product', 'customer.party']);
        });
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function generateInvoiceNumber(FiscalYear $fiscalYear): string
    {
        $count = SaleInvoice::query()
            ->where('fiscal_year_id', $fiscalYear->id)
            ->withTrashed()
            ->count();

        $sequence = str_pad((string) ($count + 1), 5, '0', STR_PAD_LEFT);
        $year     = $fiscalYear->start_date->year;

        return "SI-{$year}-{$sequence}";
    }

    private function resolvePartyId(?int $customerId): ?int
    {
        if ($customerId === null) {
            return null;
        }

        return Customer::query()->find($customerId)?->party_id;
    }

    /**
     * Delete and re-create all lines for an invoice, then compute each line total.
     * Only valid on draft invoices.
     *
     * @param  array<int,array<string,mixed>>  $lines
     */
    private function syncLines(SaleInvoice $invoice, array $lines): void
    {
        $invoice->lines()->delete();

        foreach ($lines as $line) {
            $qty       = (float) $line['quantity'];
            $unitPrice = (int) $line['unit_price_paisas'];
            $discount  = (int) ($line['discount_paisas'] ?? 0);
            $tax       = (int) ($line['tax_paisas'] ?? 0);

            // line_total = gross - discount + tax
            $lineTotal = (int) round($qty * $unitPrice) - $discount + $tax;

            SaleInvoiceLine::query()->create([
                'sale_invoice_id'   => $invoice->id,
                'product_id'        => (int) $line['product_id'],
                'product_batch_id'  => isset($line['product_batch_id']) ? (int) $line['product_batch_id'] : null,
                'description'       => $line['description'] ?? null,
                'quantity'          => $qty,
                'unit_price_paisas' => $unitPrice,
                'discount_paisas'   => $discount,
                'tax_paisas'        => $tax,
                'line_total_paisas' => $lineTotal,
            ]);
        }
    }

    /**
     * Re-read lines from DB and update all invoice-level totals.
     * subtotal = sum of gross amounts (qty × unit_price).
     * taxable  = subtotal - total discount.
     * total    = taxable + total tax.
     */
    private function recalculateTotals(SaleInvoice $invoice): void
    {
        $invoice->load('lines');

        $subtotal       = $invoice->lines->sum(
            fn (SaleInvoiceLine $l) => (int) round((float) $l->quantity * $l->unit_price_paisas)
        );
        $totalDiscount  = $invoice->lines->sum('discount_paisas');
        $taxable        = $subtotal - $totalDiscount;
        $totalTax       = $invoice->lines->sum('tax_paisas');
        $total          = $taxable + $totalTax;

        $invoice->update([
            'subtotal_paisas' => $subtotal,
            'discount_paisas' => $totalDiscount,
            'taxable_paisas'  => $taxable,
            'tax_paisas'      => $totalTax,
            'total_paisas'    => $total,
            'paid_paisas'     => 0,
            'balance_paisas'  => $total,
        ]);
    }

    private function getCurrentStock(int $productId, ?int $batchId): float
    {
        if ($batchId !== null) {
            return (float) (ProductBatch::query()->find($batchId)?->current_quantity ?? 0);
        }

        return (float) ProductBatch::query()
            ->where('product_id', $productId)
            ->sum('current_quantity');
    }
}
