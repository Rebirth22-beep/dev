<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class SaleInvoiceLineResource extends JsonResource
{
    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'product_id'        => $this->product_id,
            'product_batch_id'  => $this->product_batch_id,
            'product'           => $this->whenLoaded('product', fn () => [
                'id'   => $this->product->id,
                'name' => $this->product->name,
                'unit' => $this->product->unit,
                'sku'  => $this->product->sku,
            ]),
            'description'       => $this->description,
            'quantity'          => (float) $this->quantity,
            'unit_price_paisas' => $this->unit_price_paisas,
            'discount_paisas'   => $this->discount_paisas,
            'tax_paisas'        => $this->tax_paisas,
            'line_total_paisas' => $this->line_total_paisas,
        ];
    }
}
