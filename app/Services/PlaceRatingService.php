<?php

namespace App\Services;

use App\Models\Place;

class PlaceRatingService
{
    public function refresh(Place $place): void
    {
        $ratings = $place->approvedReviews()
            ->selectRaw('count(*) as review_count, avg(rating) as rating_average')
            ->first();

        $place->forceFill([
            'reviews_count' => (int) ($ratings->review_count ?? 0),
            'average_rating' => $ratings->rating_average !== null
                ? round((float) $ratings->rating_average, 2)
                : null,
        ])->saveQuietly();
    }
}
