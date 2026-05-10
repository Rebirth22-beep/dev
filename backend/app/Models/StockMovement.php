<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

final class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'product_batch_id',
        'source_type',
        'source_id',
        'movement_type',
        'quantity_in',
        'quantity_out',
        'balance_after',
        'movement_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'movement_type' => MovementType::class,
        'quantity_in'   => 'decimal:3',
        'quantity_out'  => 'decimal:3',
        'balance_after' => 'decimal:3',
        'movement_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function source(): MorphTo
    {
        return $this->morphTo();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
