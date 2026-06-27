<?php

namespace Database\Factories;

use App\Enums\CategoryType;
use App\Enums\PriceLevel;
use App\Models\Category;
use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Place>
 */
class PlaceFactory extends Factory
{
    protected $model = Place::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'category_id' => Category::factory(['type' => CategoryType::PLACE->value]),
            'name' => $name,
            'slug' => Str::slug($name),
            'summary' => fake()->sentence(14),
            'description' => fake()->paragraphs(2, true),
            'address' => fake()->streetAddress(),
            'district' => fake()->randomElement(['Siem Reap City', 'Prasat Bakong', 'Banteay Srei', 'Angkor Thom']),
            'latitude' => fake()->latitude(13.25, 13.55),
            'longitude' => fake()->longitude(103.75, 104.05),
            'phone' => fake()->phoneNumber(),
            'website' => fake()->url(),
            'price_level' => fake()->randomElement(PriceLevel::values()),
            'opening_hours' => [
                'monday' => '08:00-18:00',
                'tuesday' => '08:00-18:00',
                'wednesday' => '08:00-18:00',
                'thursday' => '08:00-18:00',
                'friday' => '08:00-18:00',
                'saturday' => '09:00-17:00',
                'sunday' => '09:00-17:00',
            ],
            'amenities' => fake()->randomElements(['wifi', 'parking', 'family-friendly', 'card-payment', 'english-speaking'], 3),
            'images' => [
                'https://images.unsplash.com/photo-1544735716-392fe2489ffa',
            ],
            'average_rating' => null,
            'reviews_count' => 0,
            'is_featured' => fake()->boolean(25),
            'is_published' => true,
        ];
    }
}
