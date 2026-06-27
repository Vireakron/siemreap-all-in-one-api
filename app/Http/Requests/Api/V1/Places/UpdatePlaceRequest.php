<?php

namespace App\Http\Requests\Api\V1\Places;

use App\Enums\PriceLevel;
use App\Models\Place;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Place|null $place */
        $place = $this->route('place');

        return [
            'category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['sometimes', 'string', 'max:160'],
            'slug' => [
                'nullable',
                'alpha_dash:ascii',
                'max:180',
                Rule::unique('places', 'slug')->ignore($place?->id),
            ],
            'summary' => ['sometimes', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:80'],
            'website' => ['nullable', 'url', 'max:255'],
            'price_level' => ['nullable', Rule::enum(PriceLevel::class)],
            'opening_hours' => ['nullable', 'array'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['string', 'max:80'],
            'images' => ['nullable', 'array'],
            'images.*' => ['url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
