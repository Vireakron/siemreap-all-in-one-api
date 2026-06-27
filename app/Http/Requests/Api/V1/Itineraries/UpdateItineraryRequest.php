<?php

namespace App\Http\Requests\Api\V1\Itineraries;

use App\Enums\BudgetLevel;
use App\Models\Itinerary;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItineraryRequest extends FormRequest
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
        /** @var Itinerary|null $itinerary */
        $itinerary = $this->route('itinerary');

        return [
            'category_id' => ['nullable', 'exists:categories,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'title' => ['sometimes', 'string', 'max:180'],
            'slug' => [
                'nullable',
                'alpha_dash:ascii',
                'max:200',
                Rule::unique('itineraries', 'slug')->ignore($itinerary?->id),
            ],
            'summary' => ['sometimes', 'string', 'max:500'],
            'duration_days' => ['sometimes', 'integer', 'min:1', 'max:30'],
            'budget_level' => ['nullable', Rule::enum(BudgetLevel::class)],
            'interests' => ['nullable', 'array'],
            'interests.*' => ['string', 'max:80'],
            'stops' => ['sometimes', 'array', 'min:1'],
            'stops.*.day' => ['required_with:stops', 'integer', 'min:1', 'max:30'],
            'stops.*.time' => ['nullable', 'date_format:H:i'],
            'stops.*.title' => ['required_with:stops', 'string', 'max:180'],
            'stops.*.notes' => ['nullable', 'string', 'max:1000'],
            'hero_image' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
