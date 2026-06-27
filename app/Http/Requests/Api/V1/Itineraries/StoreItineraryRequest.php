<?php

namespace App\Http\Requests\Api\V1\Itineraries;

use App\Enums\BudgetLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItineraryRequest extends FormRequest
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
        return [
            'category_id' => ['nullable', 'exists:categories,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'alpha_dash:ascii', 'max:200', 'unique:itineraries,slug'],
            'summary' => ['required', 'string', 'max:500'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:30'],
            'budget_level' => ['nullable', Rule::enum(BudgetLevel::class)],
            'interests' => ['nullable', 'array'],
            'interests.*' => ['string', 'max:80'],
            'stops' => ['required', 'array', 'min:1'],
            'stops.*.day' => ['required', 'integer', 'min:1', 'max:30'],
            'stops.*.time' => ['nullable', 'date_format:H:i'],
            'stops.*.title' => ['required', 'string', 'max:180'],
            'stops.*.notes' => ['nullable', 'string', 'max:1000'],
            'hero_image' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
