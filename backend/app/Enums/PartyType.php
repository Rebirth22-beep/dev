<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Discriminator on the shared `parties` table. Each row is exactly one of
 * these three types; module-specific tables (`customers`, `suppliers`,
 * `partners`) extend the row through a foreign key.
 */
enum PartyType: string
{
    case Customer = 'customer';
    case Supplier = 'supplier';
    case Partner = 'partner';
}
