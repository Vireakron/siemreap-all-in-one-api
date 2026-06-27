<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'description' => $this->description,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'address' => $this->address,
            'district' => $this->district,
            'coordinates' => [
                'latitude' => $this->latitude !== null ? (float) $this->latitude : null,
                'longitude' => $this->longitude !== null ? (float) $this->longitude : null,
            ],
            'contact' => [
                'phone' => $this->phone,
                'website' => $this->website,
            ],
            'price_level' => $this->price_level,
            'opening_hours' => $this->opening_hours ?? [],
            'amenities' => $this->amenities ?? [],
            'images' => $this->images ?? [],
            'rating' => [
                'average' => $this->average_rating !== null ? (float) $this->average_rating : null,
                'count' => (int) $this->reviews_count,
            ],
            'is_featured' => (bool) $this->is_featured,
            'is_published' => (bool) $this->is_published,
            'reviews' => ReviewResource::collection($this->whenLoaded('approvedReviews')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
