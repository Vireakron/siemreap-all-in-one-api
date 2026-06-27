<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Itineraries\IndexItineraryRequest;
use App\Http\Requests\Api\V1\Itineraries\StoreItineraryRequest;
use App\Http\Requests\Api\V1\Itineraries\UpdateItineraryRequest;
use App\Http\Resources\Api\V1\ItineraryResource;
use App\Models\Itinerary;
use App\Services\SlugService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ItineraryController extends Controller
{
    public function index(IndexItineraryRequest $request): AnonymousResourceCollection
    {
        $itineraries = Itinerary::query()
            ->with(['category', 'user'])
            ->search($request->validated('search'))
            ->when($request->validated('category'), function ($query, string $slug): void {
                $query->whereHas('category', fn ($query) => $query->where('slug', $slug));
            })
            ->when($request->validated('duration_days'), fn ($query, int $days) => $query->where('duration_days', $days))
            ->when($request->validated('budget_level'), fn ($query, string $level) => $query->where('budget_level', $level))
            ->when($request->has('featured'), fn ($query) => $query->where('is_featured', $request->boolean('featured')))
            ->latest()
            ->paginate($request->integer('per_page', config('api.pagination.default')));

        return ItineraryResource::collection($itineraries);
    }

    public function store(StoreItineraryRequest $request, SlugService $slugs): ItineraryResource
    {
        $data = $request->validated();
        $data['slug'] ??= $slugs->unique(Itinerary::class, $data['title']);

        return new ItineraryResource(Itinerary::create($data)->load(['category', 'user']));
    }

    public function show(Itinerary $itinerary): ItineraryResource
    {
        return new ItineraryResource($itinerary->load(['category', 'user']));
    }

    public function update(UpdateItineraryRequest $request, Itinerary $itinerary): ItineraryResource
    {
        $data = $request->validated();

        if (($data['slug'] ?? null) === null) {
            unset($data['slug']);
        }

        $itinerary->update($data);

        return new ItineraryResource($itinerary->refresh()->load(['category', 'user']));
    }

    public function destroy(Itinerary $itinerary): JsonResponse
    {
        $itinerary->delete();

        return response()->json(status: 204);
    }
}
