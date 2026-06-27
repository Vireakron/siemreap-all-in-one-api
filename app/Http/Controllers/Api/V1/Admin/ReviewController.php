<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Reviews\UpdateReviewModerationRequest;
use App\Http\Resources\Api\V1\ReviewResource;
use App\Models\Review;
use App\Services\PlaceRatingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReviewController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'place' => ['nullable', 'string', 'exists:places,slug'],
            'approved' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.config('api.pagination.max')],
        ]);

        $reviews = Review::query()
            ->with(['user', 'place.category'])
            ->when($request->query('place'), function ($query, string $slug): void {
                $query->whereHas('place', fn ($query) => $query->where('slug', $slug));
            })
            ->when($request->has('approved'), fn ($query) => $query->where('is_approved', $request->boolean('approved')))
            ->latest()
            ->paginate($request->integer('per_page', config('api.pagination.default')));

        return ReviewResource::collection($reviews);
    }

    public function update(UpdateReviewModerationRequest $request, Review $review, PlaceRatingService $ratings): ReviewResource
    {
        $review->update($request->validated());
        $ratings->refresh($review->place);

        return new ReviewResource($review->refresh()->load(['user', 'place.category']));
    }

    public function destroy(Review $review, PlaceRatingService $ratings): JsonResponse
    {
        $place = $review->place;
        $review->delete();
        $ratings->refresh($place);

        return response()->json(status: 204);
    }
}
