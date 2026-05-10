<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class SaleInvoiceLine extends Model
{
    protected $fillable = [
        'sale_invoice_id',
        'product_id',
        'product_batch_id',
        'description',
        'quantity',
        'unit_price_paisas',
        'discount_paisas',
        'tax_paisas',
        'line_total_paisas',
    ];

    protected $casts = [
        'quantity'          => 'decimal:3',
        'unit_price_paisas' => 'integer',
        'discount_paisas'   => 'integer',
        'tax_paisas'        => 'integer',
        'line_total_paisas' => 'integer',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(SaleInvoice::class, 'sale_invoice_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}
