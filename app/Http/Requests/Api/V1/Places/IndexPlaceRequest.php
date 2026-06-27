<?php

namespace App\Http\Requests\Api\V1\Places;

use App\Enums\PriceLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexPlaceRequest extends FormRequest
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
            'district' => ['nullable', 'string', 'max:120'],
            'featured' => ['nullable', 'boolean'],
            'price_level' => ['nullable', Rule::enum(PriceLevel::class)],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.config('api.pagination.max')],
        ];
    }
}
