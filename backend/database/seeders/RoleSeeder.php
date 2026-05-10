<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * R1 production-core roles. Permissions are wired in PermissionSeeder.
 * Slugs are lowercase and used by the frontend authStore for role checks.
 */
final class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Full access to every module and setting.'],
            ['name' => 'Salesman', 'slug' => 'salesman', 'description' => 'Sales invoices, customers, suppliers, products, stock lookup.'],
            ['name' => 'Accountant', 'slug' => 'accountant', 'description' => 'Accounts, ledgers, reports, partners, worker khata.'],
        ] as $row) {
            Role::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
