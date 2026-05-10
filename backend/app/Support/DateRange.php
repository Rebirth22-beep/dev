<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

/**
 * Shared from-date / to-date parsing for reports, ledgers, and analytics
 * endpoints. Keeps date filter handling consistent across services so a
 * report exported to CSV uses the same range as the on-screen table.
 */
final class DateRange
{
    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $to,
    ) {
        if ($this->from->greaterThan($this->to)) {
            throw new InvalidArgumentException('From-date must be on or before to-date.');
        }
    }

    /**
     * Build a DateRange from an array of request input. Accepts `from_date`
     * and `to_date`. When either is missing, defaults to the current calendar
     * month so reports always have a safe window.
     *
     * @param  array<string,mixed>  $input
     */
    public static function fromInput(array $input): self
    {
        $from = self::parse($input['from_date'] ?? null) ?? CarbonImmutable::now()->startOfMonth();
        $to = self::parse($input['to_date'] ?? null) ?? CarbonImmutable::now()->endOfMonth();

        return new self($from->startOfDay(), $to->endOfDay());
    }

    private static function parse(mixed $value): ?CarbonImmutable
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse((string) $value);
        } catch (\Throwable) {
            throw new InvalidArgumentException("Invalid date value: {$value}");
        }
    }

    public function days(): int
    {
        return (int) $this->from->diffInDays($this->to) + 1;
    }
}
