<?php

declare(strict_types=1);

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

/**
 * Raised by StockLedgerService when a posting workflow would push a
 * product or batch below zero. R1 always blocks negative stock.
 */
final class InsufficientStockException extends BusinessException
{
    protected int $statusCode = Response::HTTP_CONFLICT;

    public static function forProduct(string $productName, ?string $batch = null): self
    {
        $message = $batch === null
            ? "Insufficient stock for product: {$productName}."
            : "Insufficient stock for selected product batch: {$productName} ({$batch}).";

        return new self($message);
    }
}
