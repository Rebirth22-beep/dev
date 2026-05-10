<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Payment method on a sale invoice or purchase entry header.
 *
 * CASH means paid in full at the counter. CREDIT means the balance is owed
 * (party ledger). SPLIT covers partial cash + credit; allocation details
 * live in payments / payment_allocations once the payments module ships.
 */
enum PaymentType: string
{
    case Cash = 'cash';
    case Credit = 'credit';
    case Split = 'split';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Cash',
            self::Credit => 'Credit',
            self::Split => 'Split',
        };
    }
}
