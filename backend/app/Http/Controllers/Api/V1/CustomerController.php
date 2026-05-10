<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Customer;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

final class CustomerController extends Controller
{
    /**
     * Return a lightweight customer list for dropdowns.
     * Supports optional ?search= query to filter by name or phone.
     */
    public function index(Request $request): JsonResponse
    {
        $customers = Customer::query()
            ->with('party')
            ->whereHas('party', fn ($q) => $q->where('is_active', true))
            ->when(
                $request->filled('search'),
                fn ($q) => $q->whereHas('party', fn ($p) => $p
                    ->where('name', 'ilike', '%' . $request->string('search') . '%')
                    ->orWhere('phone', 'like', '%' . $request->string('search') . '%')
                ),
            )
            ->orderByDesc('id')
            ->take(100)
            ->get();

        $data = $customers->map(fn ($c) => [
            'id'    => $c->id,
            'name'  => $c->party?->name ?? '—',
            'phone' => $c->party?->phone,
        ])->values()->all();

        return ApiResponse::success($data, 'Customers loaded.');
    }
}
