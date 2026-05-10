<?php

declare(strict_types=1);

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

/**
 * Raised by JournalService when total debit paisas do not equal total
 * credit paisas on a journal entry being posted. Posting must never
 * succeed for an unbalanced entry.
 */
final class JournalNotBalancedException extends BusinessException
{
    protected int $statusCode = Response::HTTP_UNPROCESSABLE_ENTITY;

    public static function forTotals(int $debitPaisas, int $creditPaisas): self
    {
        return new self(
            "Journal entry is not balanced: debit {$debitPaisas} != credit {$creditPaisas}.",
        );
    }
}
