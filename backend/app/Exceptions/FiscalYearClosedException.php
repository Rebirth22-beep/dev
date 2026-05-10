<?php

declare(strict_types=1);

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

/**
 * Raised when a posting workflow tries to write into a fiscal year that has
 * been closed. Admin can explicitly reopen a year to allow corrections.
 */
final class FiscalYearClosedException extends BusinessException
{
    protected int $statusCode = Response::HTTP_CONFLICT;

    public static function forYear(string $fiscalYearName): self
    {
        return new self("Fiscal year is closed: {$fiscalYearName}.");
    }
}
