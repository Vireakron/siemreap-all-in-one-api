<?php

namespace App\Http\Requests\Api\V1\Events;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEventRequest extends FormRequest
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
        /** @var Event|null $event */
        $event = $this->route('event');

        return [
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['sometimes', 'string', 'max:180'],
            'slug' => [
                'nullable',
                'alpha_dash:ascii',
                'max:200',
                Rule::unique('events', 'slug')->ignore($event?->id),
            ],
            'summary' => ['sometimes', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'venue' => ['nullable', 'string', 'max:180'],
            'address' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['sometimes', 'date'],
            'ends_at' => ['nullable', 'date'],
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
