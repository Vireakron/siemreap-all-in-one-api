<?php

namespace App\Enums;

enum CategoryType: string
{
    case PLACE = 'place';
    case EVENT = 'event';
    case ITINERARY = 'itinerary';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $type) => $type->value, self::cases());
    }
}
