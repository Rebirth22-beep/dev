<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Partner extends Model
{
    protected $fillable = [
        'party_id',
        'profit_share_percent',
        'notes',
    ];

    protected $casts = [
        'profit_share_percent' => 'integer',
    ];

    public function party(): BelongsTo
    {
        return $this->belongsTo(Party::class);
    }
}
