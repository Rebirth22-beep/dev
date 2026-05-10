<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * How a worker is paid. DAILY uses `daily_wage_paisas` * attendance days.
 * MONTHLY uses `monthly_salary_paisas` per salary month.
 */
enum PayType: string
{
    case Daily = 'daily';
    case Monthly = 'monthly';
}
