<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class SaleInvoiceResource extends JsonResource
{
    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'invoice_number'   => $this->invoice_number,
            'bill_book_number' => $this->bill_book_number,
            'invoice_date'     => $this->invoice_date?->toDateString(),
            'season'           => $this->season?->value,
            'payment_type'     => $this->payment_type?->value,
            'status'           => $this->status?->value,

            'customer' => $this->whenLoaded('customer', fn () => $this->customer ? [
                'id'    => $this->customer->id,
                'name'  => $this->customer->party?->name ?? '—',
                'phone' => $this->customer->party?->phone,
            ] : null),

            'subtotal_paisas' => $this->subtotal_paisas,
            'discount_paisas' => $this->discount_paisas,
            'taxable_paisas'  => $this->taxable_paisas,
            'tax_paisas'      => $this->tax_paisas,
            'total_paisas'    => $this->total_paisas,
            'paid_paisas'     => $this->paid_paisas,
            'balance_paisas'  => $this->balance_paisas,

            'lines' => $this->whenLoaded(
                'lines',
                fn () => SaleInvoiceLineResource::collection($this->lines),
            ),

            'created_by' => $this->whenLoaded('createdBy', fn () => [
                'id'   => $this->createdBy?->id,
                'name' => $this->createdBy?->name,
            ]),

            'posted_at'    => $this->posted_at?->toIso8601String(),
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'created_at'   => $this->created_at?->toIso8601String(),
        ];
    }
}
