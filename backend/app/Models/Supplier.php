<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Supplier extends Model
{
    protected $fillable = [
        'party_id',
        'ntn',
        'strn',
        'tax_deducted_paisas',
        'notes',
    ];

    protected $casts = [
        'tax_deducted_paisas' => 'integer',
    ];

    public function party(): BelongsTo
    {
        return $this->belongsTo(Party::class);
    }
}
