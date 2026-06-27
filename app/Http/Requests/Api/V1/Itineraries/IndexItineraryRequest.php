<?php

namespace App\Http\Requests\Api\V1\Itineraries;

use App\Enums\BudgetLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexItineraryRequest extends FormRequest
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
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'budget_level' => ['nullable', Rule::enum(BudgetLevel::class)],
            'featured' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.config('api.pagination.max')],
        ];
    }
}
