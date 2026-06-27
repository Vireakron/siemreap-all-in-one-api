<?php

namespace App\Http\Requests\Api\V1\Events;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'alpha_dash:ascii', 'max:200', 'unique:events,slug'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'venue' => ['nullable', 'string', 'max:180'],
            'address' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'price_label' => ['nullable', 'string', 'max:80'],
            'organizer_name' => ['nullable', 'string', 'max:160'],
            'organizer_contact' => ['nullable', 'string', 'max:160'],
            'images' => ['nullable', 'array'],
            'images.*' => ['url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
