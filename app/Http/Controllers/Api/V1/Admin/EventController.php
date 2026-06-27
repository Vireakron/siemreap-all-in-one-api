<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Events\IndexEventRequest;
use App\Http\Requests\Api\V1\Events\StoreEventRequest;
use App\Http\Requests\Api\V1\Events\UpdateEventRequest;
use App\Http\Resources\Api\V1\EventResource;
use App\Models\Event;
use App\Services\SlugService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventController extends Controller
{
    public function index(IndexEventRequest $request): AnonymousResourceCollection
    {
        $events = Event::query()
            ->with('category')
            ->search($request->validated('search'))
            ->when($request->validated('category'), function ($query, string $slug): void {
                $query->whereHas('category', fn ($query) => $query->where('slug', $slug));
            })
            ->when($request->has('featured'), fn ($query) => $query->where('is_featured', $request->boolean('featured')))
            ->when($request->validated('from'), fn ($query, string $date) => $query->whereDate('starts_at', '>=', $date))
            ->when($request->validated('to'), fn ($query, string $date) => $query->whereDate('starts_at', '<=', $date))
            ->orderByDesc('starts_at')
            ->paginate($request->integer('per_page', config('api.pagination.default')));

        return EventResource::collection($events);
    }

    public function store(StoreEventRequest $request, SlugService $slugs): EventResource
    {
        $data = $request->validated();
        $data['slug'] ??= $slugs->unique(Event::class, $data['title']);

        return new EventResource(Event::create($data)->load('category'));
    }

    public function show(Event $event): EventResource
    {
        return new EventResource($event->load('category'));
    }

    public function update(UpdateEventRequest $request, Event $event): EventResource
    {
        $data = $request->validated();

        if (($data['slug'] ?? null) === null) {
            unset($data['slug']);
        }

        $event->update($data);

        return new EventResource($event->refresh()->load('category'));
    }

    public function destroy(Event $event): JsonResponse
    {
        $event->delete();

        return response()->json(status: 204);
    }
}
