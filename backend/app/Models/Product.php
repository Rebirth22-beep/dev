<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'sku',
        'unit',
        'pack_size',
        'units_per_carton',
        'category',
        'default_sale_price_paisas',
        'default_purchase_price_paisas',
        'low_stock_threshold',
        'is_active',
    ];

    protected $casts = [
        'default_sale_price_paisas'     => 'integer',
        'default_purchase_price_paisas' => 'integer',
        'low_stock_threshold'           => 'decimal:3',
        'is_active'                     => 'boolean',
    ];

    public function batches(): HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }
}
