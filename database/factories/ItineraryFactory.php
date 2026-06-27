<?php

namespace Database\Factories;

use App\Enums\BudgetLevel;
use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Itinerary;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Itinerary>
 */
class ItineraryFactory extends Factory
{
    protected $model = Itinerary::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'category_id' => Category::factory(['type' => CategoryType::ITINERARY->value]),
            'user_id' => null,
            'title' => Str::title(rtrim($title, '.')),
            'slug' => Str::slug($title),
            'summary' => fake()->sentence(14),
            'duration_days' => fake()->numberBetween(1, 7),
            'budget_level' => fake()->randomElement(BudgetLevel::values()),
            'interests' => fake()->randomElements(['temples', 'food', 'markets', 'culture', 'nature'], 3),
            'stops' => [
                [
                    'day' => 1,
                    'time' => '08:00',
                    'title' => 'Start at Angkor Wat',
                    'notes' => 'Arrive early for cooler weather and softer light.',
                ],
            ],
            'hero_image' => 'https://images.unsplash.com/photo-1539650116574-75c0c6d73f6e',
            'is_featured' => fake()->boolean(20),
            'is_published' => true,
        ];
    }
}
