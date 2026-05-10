<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Top-level classification for chart-of-accounts rows. Drives sign and
 * balance-sheet placement for ledger reports.
 */
enum AccountType: string
{
    case Asset = 'asset';
    case Liability = 'liability';
    case Equity = 'equity';
    case Revenue = 'revenue';
    case Expense = 'expense';

    public function isDebitNormal(): bool
    {
        return match ($this) {
            self::Asset, self::Expense => true,
            self::Liability, self::Equity, self::Revenue => false,
        };
    }
}
