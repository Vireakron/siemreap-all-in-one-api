<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Itineraries\IndexItineraryRequest;
use App\Http\Resources\Api\V1\ItineraryResource;
use App\Models\Itinerary;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ItineraryController extends Controller
{
    public function index(IndexItineraryRequest $request): AnonymousResourceCollection
    {
        $itineraries = Itinerary::query()
            ->with(['category', 'user'])
            ->published()
            ->search($request->validated('search'))
            ->when($request->validated('category'), function ($query, string $slug): void {
                $query->whereHas('category', fn ($query) => $query->where('slug', $slug));
            })
            ->when($request->validated('duration_days'), fn ($query, int $days) => $query->where('duration_days', $days))
            ->when($request->validated('budget_level'), fn ($query, string $level) => $query->where('budget_level', $level))
            ->when($request->has('featured'), fn ($query) => $query->where('is_featured', $request->boolean('featured')))
            ->orderByDesc('is_featured')
            ->orderBy('duration_days')
            ->paginate($request->integer('per_page', config('api.pagination.default')));

        return ItineraryResource::collection($itineraries);
    }

    public function show(Itinerary $itinerary): ItineraryResource
    {
        abort_unless($itinerary->is_published, 404);

        return new ItineraryResource($itinerary->load(['category', 'user']));
    }
}
