<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Posting state for sale invoices, purchase entries, returns, and adjustments.
 *
 * Documents start as DRAFT, become POSTED when a service runs the posting
 * workflow (stock + ledger + audit), and can later become CANCELLED through a
 * reversal workflow. Posted documents are never edited in place.
 */
enum InvoiceStatus: string
{
    case Draft = 'draft';
    case Posted = 'posted';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Posted => 'Posted',
            self::Cancelled => 'Cancelled',
        };
    }

    public function isPosted(): bool
    {
        return $this === self::Posted;
    }

    public function isEditable(): bool
    {
        return $this === self::Draft;
    }
}
