<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Events\IndexEventRequest;
use App\Http\Resources\Api\V1\EventResource;
use App\Models\Event;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventController extends Controller
{
    public function index(IndexEventRequest $request): AnonymousResourceCollection
    {
        $events = Event::query()
            ->with('category')
            ->published()
            ->search($request->validated('search'))
            ->when($request->validated('category'), function ($query, string $slug): void {
                $query->whereHas('category', fn ($query) => $query->where('slug', $slug));
            })
            ->when($request->has('featured'), fn ($query) => $query->where('is_featured', $request->boolean('featured')))
            ->when($request->boolean('upcoming'), fn ($query) => $query->upcoming())
            ->when($request->validated('from'), fn ($query, string $date) => $query->whereDate('starts_at', '>=', $date))
            ->when($request->validated('to'), fn ($query, string $date) => $query->whereDate('starts_at', '<=', $date))
            ->orderBy('starts_at')
            ->paginate($request->integer('per_page', config('api.pagination.default')));

        return EventResource::collection($events);
    }

    public function show(Event $event): EventResource
    {
        abort_unless($event->is_published, 404);

        return new EventResource($event->load('category'));
    }
}
