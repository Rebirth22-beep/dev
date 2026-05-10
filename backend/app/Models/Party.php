<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PartyType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Party extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type',
        'name',
        'phone',
        'email',
        'address',
        'opening_balance_paisas',
        'opening_balance_type',
        'is_active',
    ];

    protected $casts = [
        'type'                   => PartyType::class,
        'opening_balance_paisas' => 'integer',
        'is_active'              => 'boolean',
    ];

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    public function supplier(): HasOne
    {
        return $this->hasOne(Supplier::class);
    }

    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class);
    }
}
