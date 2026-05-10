<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ProductBatch extends Model
{
    protected $fillable = [
        'product_id',
        'batch_number',
        'expiry_date',
        'purchase_entry_id',
        'quantity_in',
        'quantity_out',
        'current_quantity',
        'cost_paisas',
    ];

    protected $casts = [
        'expiry_date'      => 'date',
        'quantity_in'      => 'decimal:3',
        'quantity_out'     => 'decimal:3',
        'current_quantity' => 'decimal:3',
        'cost_paisas'      => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
