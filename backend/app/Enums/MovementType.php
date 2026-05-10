<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Reason a stock movement was created. Stock movements are immutable; the
 * source_type / source_id columns point back to the originating document.
 */
enum MovementType: string
{
    case Purchase = 'purchase';
    case Sale = 'sale';
    case SalesReturn = 'sales_return';
    case PurchaseReturn = 'purchase_return';
    case AdjustmentIn = 'adjustment_in';
    case AdjustmentOut = 'adjustment_out';
    case OpeningBalance = 'opening_balance';

    public function increasesStock(): bool
    {
        return match ($this) {
            self::Purchase, self::SalesReturn, self::AdjustmentIn, self::OpeningBalance => true,
            self::Sale, self::PurchaseReturn, self::AdjustmentOut => false,
        };
    }
}
