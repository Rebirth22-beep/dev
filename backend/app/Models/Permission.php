<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * One permission key (e.g. "sales.create"). Roles attach to permissions
 * through the `role_permission` pivot. Policies and the frontend
 * permission helper read these keys.
 */
class Permission extends Model
{
    protected $fillable = ['module', 'action', 'key', 'description'];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }
}
