<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Places\IndexPlaceRequest;
use App\Http\Resources\Api\V1\PlaceResource;
use App\Models\Place;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PlaceController extends Controller
{
    public function index(IndexPlaceRequest $request): AnonymousResourceCollection
    {
        $places = Place::query()
            ->with('category')
            ->published()
            ->search($request->validated('search'))
            ->when($request->validated('category'), function ($query, string $slug): void {
                $query->whereHas('category', fn ($query) => $query->where('slug', $slug));
            })
            ->when($request->validated('district'), fn ($query, string $district) => $query->where('district', $district))
            ->when($request->has('featured'), fn ($query) => $query->where('is_featured', $request->boolean('featured')))
            ->when($request->validated('price_level'), fn ($query, string $level) => $query->where('price_level', $level))
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate($request->integer('per_page', config('api.pagination.default')));

        return PlaceResource::collection($places);
    }

    public function show(Place $place): PlaceResource
    {
        abort_unless($place->is_published, 404);

        $place->load([
            'category',
            'approvedReviews' => fn ($query) => $query->latest()->limit(10),
            'approvedReviews.user',
        ]);

        return new PlaceResource($place);
    }
}
