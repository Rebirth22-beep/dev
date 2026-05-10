<?php

declare(strict_types=1);

namespace App\Http\Requests\SaleInvoice;

use App\Enums\PaymentType;
use App\Enums\Season;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the payload for creating a new sale invoice.
 * All money values must arrive as paisas (integers).
 * Totals are calculated server-side; never trust client-sent totals.
 */
final class StoreSaleInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string,mixed> */
    public function rules(): array
    {
        return [
            'customer_id'      => ['nullable', 'integer', Rule::exists('customers', 'id')],
            'invoice_date'     => ['required', 'date'],
            'payment_type'     => ['required', 'string', Rule::enum(PaymentType::class)],
            'season'           => ['nullable', 'string', Rule::enum(Season::class)],
            'bill_book_number' => ['nullable', 'string', 'max:50'],

            'lines'                     => ['required', 'array', 'min:1'],
            'lines.*.product_id'        => ['required', 'integer', Rule::exists('products', 'id')->where('is_active', true)],
            'lines.*.product_batch_id'  => ['nullable', 'integer', Rule::exists('product_batches', 'id')],
            'lines.*.description'       => ['nullable', 'string', 'max:255'],
            'lines.*.quantity'          => ['required', 'numeric', 'gt:0'],
            'lines.*.unit_price_paisas' => ['required', 'integer', 'min:0'],
            'lines.*.discount_paisas'   => ['nullable', 'integer', 'min:0'],
            'lines.*.tax_paisas'        => ['nullable', 'integer', 'min:0'],
        ];
    }

    /** @return array<string,string> */
    public function messages(): array
    {
        return [
            'lines.required'               => 'At least one line item is required.',
            'lines.min'                    => 'At least one line item is required.',
            'lines.*.product_id.required'  => 'Each line must have a product selected.',
            'lines.*.quantity.gt'          => 'Quantity must be greater than zero.',
            'lines.*.unit_price_paisas.min' => 'Unit price cannot be negative.',
        ];
    }
}
