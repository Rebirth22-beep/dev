<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Master seeder. Order matters: roles -> permissions (which reads roles) ->
 * admin user (which reads roles). Add new seeders below in dependency order.
 */
final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            AdminUserSeeder::class,
            FiscalYearSeeder::class,
            ProductSeeder::class,
            CustomerSeeder::class,
        ]);
    }
}
