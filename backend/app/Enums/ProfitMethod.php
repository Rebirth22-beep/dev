<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * How profit is calculated when a sale line draws from inventory.
 *
 * FIFO uses the oldest available batch cost. AVERAGE uses weighted average
 * cost across active batches. Configurable through `pricing.profit_method`
 * in config/erp.php.
 */
enum ProfitMethod: string
{
    case FIFO = 'FIFO';
    case Average = 'AVERAGE';
}
