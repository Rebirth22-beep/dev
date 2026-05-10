<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentType;
use App\Enums\Season;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class SaleInvoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'bill_book_number',
        'customer_id',
        'party_id',
        'fiscal_year_id',
        'invoice_date',
        'season',
        'payment_type',
        'status',
        'subtotal_paisas',
        'discount_paisas',
        'taxable_paisas',
        'tax_paisas',
        'total_paisas',
        'paid_paisas',
        'balance_paisas',
        'posted_at',
        'cancelled_at',
        'created_by',
    ];

    protected $casts = [
        'status'           => InvoiceStatus::class,
        'payment_type'     => PaymentType::class,
        'season'           => Season::class,
        'invoice_date'     => 'date',
        'posted_at'        => 'datetime',
        'cancelled_at'     => 'datetime',
        'subtotal_paisas'  => 'integer',
        'discount_paisas'  => 'integer',
        'taxable_paisas'   => 'integer',
        'tax_paisas'       => 'integer',
        'total_paisas'     => 'integer',
        'paid_paisas'      => 'integer',
        'balance_paisas'   => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function party(): BelongsTo
    {
        return $this->belongsTo(Party::class);
    }

    public function fiscalYear(): BelongsTo
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(SaleInvoiceLine::class);
    }
}
