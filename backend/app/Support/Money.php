<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;

/**
 * Paisa <-> rupee helpers.
 *
 * Money is stored in the database as integer paisas. UI, print, and exports
 * show rupees. All conversion goes through this class. Never store rupees as
 * the source of truth.
 */
final class Money
{
    public const PAISAS_PER_RUPEE = 100;

    /**
     * Convert a rupee value (string, float, int) into integer paisas.
     *
     * Strings are preferred for inbound API data because they avoid float drift.
     */
    public static function toPaisas(string|int|float $rupees): int
    {
        if (is_int($rupees)) {
            return $rupees * self::PAISAS_PER_RUPEE;
        }

        $clean = is_string($rupees)
            ? trim(str_replace([',', ' '], '', $rupees))
            : (string) $rupees;

        if ($clean === '' || ! is_numeric($clean)) {
            throw new InvalidArgumentException("Cannot convert '{$rupees}' to paisas.");
        }

        // Use bcmath-friendly string math to keep whole-paisa precision.
        $negative = str_starts_with($clean, '-');
        if ($negative) {
            $clean = substr($clean, 1);
        }

        [$wholePart, $fractionPart] = array_pad(explode('.', $clean, 2), 2, '0');
        $fractionPart = substr(str_pad($fractionPart, 2, '0'), 0, 2);

        $paisas = ((int) $wholePart) * self::PAISAS_PER_RUPEE + (int) $fractionPart;

        return $negative ? -$paisas : $paisas;
    }

    public static function toRupees(int $paisas): float
    {
        return $paisas / self::PAISAS_PER_RUPEE;
    }

    /**
     * Format paisas as a human-readable rupee string for print/export.
     * Example: 125000 -> "1,250.00".
     */
    public static function format(int $paisas, int $decimals = 2): string
    {
        return number_format($paisas / self::PAISAS_PER_RUPEE, $decimals, '.', ',');
    }

    /**
     * Format with currency symbol prefix. Example: 125000 -> "Rs 1,250.00".
     */
    public static function formatWithSymbol(int $paisas, string $symbol = 'Rs', int $decimals = 2): string
    {
        return $symbol.' '.self::format($paisas, $decimals);
    }

    /**
     * Sum a list of paisa amounts. Always returns an integer.
     *
     * @param  iterable<int|null>  $paisaAmounts
     */
    public static function sum(iterable $paisaAmounts): int
    {
        $total = 0;
        foreach ($paisaAmounts as $amount) {
            $total += (int) $amount;
        }

        return $total;
    }
}
