<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\BusinessException;
use App\Http\Requests\SaleInvoice\StoreSaleInvoiceRequest;
use App\Http\Resources\SaleInvoiceResource;
use App\Models\SaleInvoice;
use App\Services\SaleInvoice\SaleInvoiceService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

final class SaleInvoiceController extends Controller
{
    public function __construct(private readonly SaleInvoiceService $service)
    {
    }

    /** List invoices with optional filters. */
    public function index(Request $request): JsonResponse
    {
        $query = SaleInvoice::query()
            ->with(['customer.party'])
            ->orderByDesc('invoice_date')
            ->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('from')) {
            $query->where('invoice_date', '>=', $request->string('from')->toString());
        }

        if ($request->filled('to')) {
            $query->where('invoice_date', '<=', $request->string('to')->toString());
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->integer('customer_id'));
        }

        $invoices = $query->paginate($request->integer('per_page', 20));

        return ApiResponse::paginated(
            SaleInvoiceResource::collection($invoices),
            'Invoices loaded.',
        );
    }

    /** Create a new draft invoice. */
    public function store(StoreSaleInvoiceRequest $request): JsonResponse
    {
        try {
            $invoice = $this->service->create($request->validated(), $request->user());
        } catch (BusinessException $e) {
            return ApiResponse::error($e->getMessage(), $e->errors(), $e->statusCode());
        }

        return ApiResponse::created(
            new SaleInvoiceResource($invoice),
            'Invoice created.',
        );
    }

    /** Load a single invoice with all its lines. */
    public function show(SaleInvoice $saleInvoice): JsonResponse
    {
        $saleInvoice->load(['lines.product', 'customer.party', 'createdBy']);

        return ApiResponse::success(
            new SaleInvoiceResource($saleInvoice),
            'Invoice loaded.',
        );
    }

    /** Post a draft invoice — locks it and records stock movements. */
    public function post(SaleInvoice $saleInvoice, Request $request): JsonResponse
    {
        try {
            $invoice = $this->service->post($saleInvoice, $request->user());
        } catch (BusinessException $e) {
            return ApiResponse::error($e->getMessage(), $e->errors(), $e->statusCode());
        }

        return ApiResponse::success(
            new SaleInvoiceResource($invoice->load(['lines.product', 'customer.party'])),
            'Invoice posted.',
        );
    }

    /** Cancel a posted invoice — reverses stock movements. */
    public function cancel(SaleInvoice $saleInvoice, Request $request): JsonResponse
    {
        try {
            $invoice = $this->service->cancel($saleInvoice, $request->user());
        } catch (BusinessException $e) {
            return ApiResponse::error($e->getMessage(), $e->errors(), $e->statusCode());
        }

        return ApiResponse::success(
            new SaleInvoiceResource($invoice->load(['lines.product', 'customer.party'])),
            'Invoice cancelled.',
        );
    }
}
