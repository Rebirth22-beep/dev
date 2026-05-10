<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Shared filter parsing for report, ledger, and analytics endpoints.
 *
 * Filter parameter names match docs/05-api-contracts.md section 4. Backend
 * services should ask this class for typed values instead of pulling them
 * directly from the request, so visible reports and exported reports always
 * use the same range and lookups.
 */
final class ReportFilters
{
    /**
     * @param  array<string,mixed>  $input
     */
    public function __construct(
        public readonly DateRange $dateRange,
        public readonly ?int $partyId = null,
        public readonly ?int $customerId = null,
        public readonly ?int $supplierId = null,
        public readonly ?int $productId = null,
        public readonly ?int $fiscalYearId = null,
        public readonly ?string $status = null,
        public readonly ?string $search = null,
        public readonly int $page = 1,
        public readonly int $perPage = 25,
        public readonly ?string $sort = null,
        public readonly string $direction = 'desc',
    ) {
    }

    /**
     * @param  array<string,mixed>  $input
     */
    public static function fromInput(array $input): self
    {
        $perPage = (int) ($input['per_page'] ?? 25);
        $perPage = max(1, min($perPage, 200));

        $page = max(1, (int) ($input['page'] ?? 1));

        $direction = strtolower((string) ($input['direction'] ?? 'desc'));
        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        return new self(
            dateRange: DateRange::fromInput($input),
            partyId: self::nullableInt($input['party_id'] ?? null),
            customerId: self::nullableInt($input['customer_id'] ?? null),
            supplierId: self::nullableInt($input['supplier_id'] ?? null),
            productId: self::nullableInt($input['product_id'] ?? null),
            fiscalYearId: self::nullableInt($input['fiscal_year_id'] ?? null),
            status: self::nullableString($input['status'] ?? null),
            search: self::nullableString($input['search'] ?? null),
            page: $page,
            perPage: $perPage,
            sort: self::nullableString($input['sort'] ?? null),
            direction: $direction,
        );
    }

    private static function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    private static function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
