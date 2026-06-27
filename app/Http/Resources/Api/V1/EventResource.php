<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'description' => $this->description,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'venue' => $this->venue,
            'address' => $this->address,
            'starts_at' => $this->starts_at?->toISOString(),
            'ends_at' => $this->ends_at?->toISOString(),
            'price_label' => $this->price_label,
            'organizer' => [
                'name' => $this->organizer_name,
                'contact' => $this->organizer_contact,
            ],
            'images' => $this->images ?? [],
            'is_featured' => (bool) $this->is_featured,
            'is_published' => (bool) $this->is_published,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
