<?php

namespace App\Enums;

enum BudgetLevel: string
{
    case BUDGET = 'budget';
    case MODERATE = 'moderate';
    case COMFORT = 'comfort';
    case LUXURY = 'luxury';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $level) => $level->value, self::cases());
    }
}
