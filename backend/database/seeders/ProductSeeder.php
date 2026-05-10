<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Sample products for development and testing.
 * Prices are in paisas (100 paisas = 1 rupee).
 * Remove or extend this seeder before going to production.
 */
final class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'                          => 'Wheat Seeds',
                'sku'                           => 'SEED-WHT-001',
                'unit'                          => 'kg',
                'category'                      => 'Seeds',
                'default_sale_price_paisas'     => 15000,
                'default_purchase_price_paisas' => 12000,
                'low_stock_threshold'           => 100,
            ],
            [
                'name'                          => 'Rice Seeds (IRRI-6)',
                'sku'                           => 'SEED-RIC-001',
                'unit'                          => 'kg',
                'category'                      => 'Seeds',
                'default_sale_price_paisas'     => 8500,
                'default_purchase_price_paisas' => 6500,
                'low_stock_threshold'           => 100,
            ],
            [
                'name'                          => 'Cotton Seeds',
                'sku'                           => 'SEED-COT-001',
                'unit'                          => 'kg',
                'category'                      => 'Seeds',
                'default_sale_price_paisas'     => 20000,
                'default_purchase_price_paisas' => 16000,
                'low_stock_threshold'           => 50,
            ],
            [
                'name'                          => 'Urea Fertilizer',
                'sku'                           => 'FERT-URE-50KG',
                'unit'                          => 'bag',
                'category'                      => 'Fertilizers',
                'default_sale_price_paisas'     => 450000,
                'default_purchase_price_paisas' => 400000,
                'low_stock_threshold'           => 20,
            ],
            [
                'name'                          => 'DAP Fertilizer',
                'sku'                           => 'FERT-DAP-50KG',
                'unit'                          => 'bag',
                'category'                      => 'Fertilizers',
                'default_sale_price_paisas'     => 1100000,
                'default_purchase_price_paisas' => 1000000,
                'low_stock_threshold'           => 20,
            ],
            [
                'name'                          => 'Lambda Pesticide',
                'sku'                           => 'PEST-LAM-500ML',
                'unit'                          => 'bottle',
                'category'                      => 'Pesticides',
                'default_sale_price_paisas'     => 85000,
                'default_purchase_price_paisas' => 70000,
                'low_stock_threshold'           => 10,
            ],
        ];

        foreach ($products as $data) {
            Product::query()->updateOrCreate(
                ['sku' => $data['sku']],
                array_merge($data, ['is_active' => true]),
            );
        }
    }
}
