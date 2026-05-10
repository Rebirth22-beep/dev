<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\FiscalYear;
use Illuminate\Database\Seeder;

/**
 * Creates the current Pakistani fiscal year (July–June).
 * Only one fiscal year is active at a time. Running db:seed again
 * is safe because updateOrCreate checks by name.
 */
final class FiscalYearSeeder extends Seeder
{
    public function run(): void
    {
        // Deactivate any existing active years first so only one is active.
        FiscalYear::query()->where('is_active', true)->update(['is_active' => false]);

        FiscalYear::query()->updateOrCreate(
            ['name' => 'FY 2025-2026'],
            [
                'start_date' => '2025-07-01',
                'end_date'   => '2026-06-30',
                'is_active'  => true,
                'closed_at'  => null,
            ],
        );
    }
}
