<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * One admin user so the Handler can sign in immediately after first-run
 * setup. Production should rotate this password on first login.
 *
 * Default credentials (development only):
 *   email    : admin@al-ghani.local
 *   password : Admin@1234
 */
final class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::query()->where('slug', 'admin')->first();
        if ($adminRole === null) {
            return;
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@al-ghani.local'],
            [
                'name' => 'Al-Ghani Admin',
                'phone' => null,
                'password' => 'Admin@1234',
                'role_id' => $adminRole->id,
                'is_active' => true,
            ],
        );
    }
}
