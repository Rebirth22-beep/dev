<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PartyType;
use App\Models\Customer;
use App\Models\Party;
use Illuminate\Database\Seeder;

/**
 * Sample customers for development and testing.
 * Each customer requires a parent party row (shared contact info).
 * Remove or extend this seeder before going to production.
 */
final class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name'  => 'Muhammad Arif Khan',
                'phone' => '0300-1234567',
            ],
            [
                'name'  => 'Khan Agri Traders',
                'phone' => '0311-9876543',
            ],
            [
                'name'  => 'Baig Brothers Supplies',
                'phone' => '0321-5556677',
            ],
        ];

        foreach ($customers as $data) {
            // Find or create the party row (shared contact record).
            $party = Party::query()->firstOrCreate(
                ['name' => $data['name'], 'type' => PartyType::Customer],
                [
                    'phone'     => $data['phone'],
                    'is_active' => true,
                ],
            );

            // Find or create the customer extension row.
            Customer::query()->firstOrCreate(
                ['party_id' => $party->id],
                ['credit_limit_paisas' => 0, 'tax_disabled' => false],
            );
        }
    }
}
