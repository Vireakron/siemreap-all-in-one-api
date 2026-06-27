<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Reviews\StoreReviewRequest;
use App\Http\Resources\Api\V1\ReviewResource;
use App\Models\Place;
use App\Models\Review;
use App\Services\PlaceRatingService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReviewController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'place' => ['nullable', 'string', 'exists:places,slug'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.config('api.pagination.max')],
        ]);

        $reviews = Review::query()
            ->with(['user', 'place.category'])
            ->approved()
            ->when($request->query('place'), function ($query, string $slug): void {
                $query->whereHas('place', fn ($query) => $query->where('slug', $slug));
            })
            ->latest()
            ->paginate($request->integer('per_page', config('api.pagination.default')));

        return ReviewResource::collection($reviews);
    }

    public function store(StoreReviewRequest $request, Place $place, PlaceRatingService $ratings): ReviewResource
    {
        abort_unless($place->is_published, 404);

        $review = Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'place_id' => $place->id,
            ],
            [
                ...$request->validated(),
                'is_approved' => false,
            ],
        );

        $ratings->refresh($place);

        return (new ReviewResource($review->load(['user', 'place'])))
            ->additional([
                'message' => $review->wasRecentlyCreated
                    ? 'Review submitted for moderation.'
                    : 'Review updated and sent back to moderation.',
            ]);
    }
}
