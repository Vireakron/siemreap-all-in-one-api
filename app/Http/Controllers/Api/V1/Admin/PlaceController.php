<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Places\IndexPlaceRequest;
use App\Http\Requests\Api\V1\Places\StorePlaceRequest;
use App\Http\Requests\Api\V1\Places\UpdatePlaceRequest;
use App\Http\Resources\Api\V1\PlaceResource;
use App\Models\Place;
use App\Services\SlugService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PlaceController extends Controller
{
    public function index(IndexPlaceRequest $request): AnonymousResourceCollection
    {
        $places = Place::query()
            ->with('category')
            ->search($request->validated('search'))
            ->when($request->validated('category'), function ($query, string $slug): void {
                $query->whereHas('category', fn ($query) => $query->where('slug', $slug));
            })
            ->when($request->validated('district'), fn ($query, string $district) => $query->where('district', $district))
            ->when($request->has('featured'), fn ($query) => $query->where('is_featured', $request->boolean('featured')))
            ->when($request->validated('price_level'), fn ($query, string $level) => $query->where('price_level', $level))
            ->latest()
            ->paginate($request->integer('per_page', config('api.pagination.default')));

        return PlaceResource::collection($places);
    }

    public function store(StorePlaceRequest $request, SlugService $slugs): PlaceResource
    {
        $data = $request->validated();
        $data['slug'] ??= $slugs->unique(Place::class, $data['name']);

        return new PlaceResource(Place::create($data)->load('category'));
    }

    public function show(Place $place): PlaceResource
    {
        return new PlaceResource($place->load(['category', 'approvedReviews.user']));
    }

    public function update(UpdatePlaceRequest $request, Place $place): PlaceResource
    {
        $data = $request->validated();

        if (($data['slug'] ?? null) === null) {
            unset($data['slug']);
        }

        $place->update($data);

        return new PlaceResource($place->refresh()->load('category'));
    }

    public function destroy(Place $place): JsonResponse
    {
        $place->delete();

        return response()->json(status: 204);
    }
}
