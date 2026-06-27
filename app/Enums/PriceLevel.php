<?php

namespace App\Enums;

enum PriceLevel: string
{
    case FREE = 'free';
    case BUDGET = 'budget';
    case MODERATE = 'moderate';
    case PREMIUM = 'premium';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $level) => $level->value, self::cases());
    }
}
