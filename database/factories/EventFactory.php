<?php

namespace Database\Factories;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        $startsAt = fake()->dateTimeBetween('now', '+3 months');

        return [
            'category_id' => Category::factory(['type' => CategoryType::EVENT->value]),
            'title' => Str::title(rtrim($title, '.')),
            'slug' => Str::slug($title),
            'summary' => fake()->sentence(14),
            'description' => fake()->paragraphs(2, true),
            'venue' => fake()->company(),
            'address' => fake()->streetAddress(),
            'starts_at' => $startsAt,
            'ends_at' => fake()->dateTimeBetween($startsAt, '+4 months'),
            'price_label' => fake()->randomElement(['Free', '$5', '$15', 'Ticketed']),
            'organizer_name' => fake()->company(),
            'organizer_contact' => fake()->email(),
            'images' => [
                'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee',
            ],
            'is_featured' => fake()->boolean(20),
            'is_published' => true,
        ];
    }
}
