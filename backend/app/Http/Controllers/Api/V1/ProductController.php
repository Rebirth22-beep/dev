<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Product;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

final class ProductController extends Controller
{
    /**
     * Product lookup endpoint for invoice line-item dropdowns.
     * Returns id, name, unit, sku, and default sale price.
     * Supports optional ?search= query to filter by name or SKU.
     */
    public function lookup(Request $request): JsonResponse
    {
        $products = Product::query()
            ->where('is_active', true)
            ->when(
                $request->filled('search'),
                fn ($q) => $q
                    ->where('name', 'ilike', '%' . $request->string('search') . '%')
                    ->orWhere('sku', 'ilike', '%' . $request->string('search') . '%'),
            )
            ->orderBy('name')
            ->take(100)
            ->get(['id', 'name', 'unit', 'sku', 'default_sale_price_paisas']);

        return ApiResponse::success($products, 'Products loaded.');
    }
}
