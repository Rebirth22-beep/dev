<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Creates the R1 permission keys and attaches them to the three core roles.
 *
 * Permission key format is `module.action`. Backend Policies and the
 * frontend `usePermission` hook both read these keys. Adding a permission
 * here does NOT grant it to a role automatically -- the role-to-permission
 * map at the bottom of this file is the source of truth.
 */
final class PermissionSeeder extends Seeder
{
    /**
     * Every permission known to R1. Format: module => [action, ...].
     *
     * @var array<string,array<int,string>>
     */
    private const PERMISSIONS = [
        'sales' => ['viewAny', 'create', 'post', 'cancel', 'export'],
        'purchases' => ['viewAny', 'create', 'post', 'cancel', 'export'],
        'sales_returns' => ['viewAny', 'create', 'post'],
        'purchase_returns' => ['viewAny', 'create', 'post'],
        'customers' => ['viewAny', 'view', 'create', 'update', 'delete'],
        'suppliers' => ['viewAny', 'view', 'create', 'update', 'delete'],
        'partners' => ['viewAny', 'view', 'create', 'update'],
        'workers' => ['viewAny', 'view', 'create', 'update', 'attendance', 'salary'],
        'products' => ['viewAny', 'view', 'create', 'update'],
        'batches' => ['viewAny'],
        'stock' => ['viewAny', 'adjust'],
        'accounts' => ['viewAny'],
        'reports' => ['viewAny', 'financial', 'profit', 'export'],
        'settings' => ['viewAny', 'update'],
        'users' => ['manage'],
        'roles' => ['manage'],
        'audit' => ['viewAny'],
    ];

    public function run(): void
    {
        $allKeys = [];

        foreach (self::PERMISSIONS as $module => $actions) {
            foreach ($actions as $action) {
                $key = "{$module}.{$action}";
                $allKeys[] = $key;

                Permission::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'module' => $module,
                        'action' => $action,
                        'description' => "Allow {$action} on {$module}.",
                    ],
                );
            }
        }

        $this->attachToRole('admin', $allKeys);

        $this->attachToRole('salesman', [
            'sales.viewAny', 'sales.create', 'sales.post',
            'sales_returns.viewAny', 'sales_returns.create',
            'customers.viewAny', 'customers.view', 'customers.create', 'customers.update',
            'suppliers.viewAny', 'suppliers.view',
            'products.viewAny', 'products.view',
            'batches.viewAny',
            'stock.viewAny',
            'workers.viewAny',
        ]);

        $this->attachToRole('accountant', [
            'accounts.viewAny',
            'reports.viewAny', 'reports.financial', 'reports.export',
            'partners.viewAny', 'partners.view', 'partners.create', 'partners.update',
            'customers.viewAny', 'customers.view',
            'suppliers.viewAny', 'suppliers.view',
            'workers.viewAny', 'workers.view', 'workers.attendance', 'workers.salary',
            'audit.viewAny',
        ]);
    }

    /**
     * @param  array<int,string>  $permissionKeys
     */
    private function attachToRole(string $roleSlug, array $permissionKeys): void
    {
        $role = Role::query()->where('slug', $roleSlug)->first();
        if ($role === null) {
            return;
        }

        $ids = Permission::query()
            ->whereIn('key', $permissionKeys)
            ->pluck('id')
            ->all();

        $role->permissions()->sync($ids);
    }
}
