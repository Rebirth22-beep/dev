<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Default invoice print size. Users can override per-print at the action
 * modal that appears after a sale invoice is posted (Print A4 / Print A5 /
 * WhatsApp / Close).
 */
enum PrintSize: string
{
    case A4 = 'A4';
    case A5 = 'A5';
}
