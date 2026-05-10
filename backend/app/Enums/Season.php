<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Optional season tag on sale and purchase headers, used by reports to
 * group activity for agricultural-trading customers.
 */
enum Season: string
{
    case Kharif = 'kharif';
    case Rabi = 'rabi';
    case Summer = 'summer';
    case Winter = 'winter';
    case None = 'none';

    public function label(): string
    {
        return match ($this) {
            self::Kharif => 'Kharif',
            self::Rabi => 'Rabi',
            self::Summer => 'Summer',
            self::Winter => 'Winter',
            self::None => 'None',
        };
    }
}
