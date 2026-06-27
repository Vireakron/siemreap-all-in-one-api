<?php

namespace Database\Seeders;

use App\Enums\BudgetLevel;
use App\Enums\CategoryType;
use App\Enums\PriceLevel;
use App\Models\Category;
use App\Models\Event;
use App\Models\Itinerary;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use App\Services\PlaceRatingService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@siemreap.local'],
            [
                'name' => 'Siem Reap Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ],
        );

        $traveler = User::updateOrCreate(
            ['email' => 'traveler@example.com'],
            [
                'name' => 'Sample Traveler',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ],
        );

        $temples = Category::updateOrCreate(
            ['slug' => 'temples-heritage'],
            [
                'type' => CategoryType::PLACE->value,
                'name' => 'Temples & Heritage',
                'description' => 'Ancient monuments, heritage sites, and cultural landmarks.',
                'icon' => 'landmark',
                'sort_order' => 1,
                'is_active' => true,
            ],
        );

        $food = Category::updateOrCreate(
            ['slug' => 'food-nightlife'],
            [
                'type' => CategoryType::PLACE->value,
                'name' => 'Food & Nightlife',
                'description' => 'Restaurants, bars, markets, and evening experiences.',
                'icon' => 'utensils',
                'sort_order' => 2,
                'is_active' => true,
            ],
        );

        $events = Category::updateOrCreate(
            ['slug' => 'community-events'],
            [
                'type' => CategoryType::EVENT->value,
                'name' => 'Community Events',
                'description' => 'Festivals, talks, workshops, and local gatherings.',
                'icon' => 'calendar-days',
                'sort_order' => 3,
                'is_active' => true,
            ],
        );

        $routes = Category::updateOrCreate(
            ['slug' => 'ready-made-routes'],
            [
                'type' => CategoryType::ITINERARY->value,
                'name' => 'Ready-Made Routes',
                'description' => 'Curated day plans for first-time and returning visitors.',
                'icon' => 'map',
                'sort_order' => 4,
                'is_active' => true,
            ],
        );

        $angkorWat = Place::updateOrCreate(
            ['slug' => 'angkor-wat'],
            [
                'category_id' => $temples->id,
                'name' => 'Angkor Wat',
                'summary' => 'The iconic temple complex and sunrise centerpiece of Siem Reap.',
                'description' => 'Explore galleries, bas-reliefs, and the central towers of Cambodia\'s most famous heritage site.',
                'address' => 'Angkor Archaeological Park',
                'district' => 'Angkor Thom',
                'latitude' => 13.4125,
                'longitude' => 103.8670,
                'phone' => null,
                'website' => 'https://apsaraauthority.gov.kh',
                'price_level' => PriceLevel::PREMIUM->value,
                'opening_hours' => [
                    'daily' => '05:00-17:30',
                ],
                'amenities' => ['guided-tours', 'parking', 'restrooms'],
                'images' => ['https://images.unsplash.com/photo-1539650116574-75c0c6d73f6e'],
                'is_featured' => true,
                'is_published' => true,
            ],
        );

        $oldMarket = Place::updateOrCreate(
            ['slug' => 'old-market-psar-chas'],
            [
                'category_id' => $food->id,
                'name' => 'Old Market (Psar Chas)',
                'summary' => 'A central market for street food, souvenirs, produce, and daily local life.',
                'description' => 'A compact stop near Pub Street with local snacks, fresh ingredients, and stalls for gifts.',
                'address' => 'Psar Chas, Siem Reap City',
                'district' => 'Siem Reap City',
                'latitude' => 13.3530,
                'longitude' => 103.8552,
                'phone' => null,
                'website' => null,
                'price_level' => PriceLevel::BUDGET->value,
                'opening_hours' => [
                    'daily' => '07:00-20:00',
                ],
                'amenities' => ['food-stalls', 'souvenirs', 'walkable'],
                'images' => ['https://images.unsplash.com/photo-1500530855697-b586d89ba3ee'],
                'is_featured' => true,
                'is_published' => true,
            ],
        );

        Event::updateOrCreate(
            ['slug' => 'khmer-craft-evening'],
            [
                'category_id' => $events->id,
                'title' => 'Khmer Craft Evening',
                'summary' => 'Meet local makers and learn about handmade textiles, ceramics, and carvings.',
                'description' => 'A relaxed evening program with demonstrations, small bites, and local creative businesses.',
                'venue' => 'Kandal Village',
                'address' => 'Kandal Village, Siem Reap City',
                'starts_at' => now()->addWeeks(2)->setTime(17, 30),
                'ends_at' => now()->addWeeks(2)->setTime(20, 0),
                'price_label' => 'Free',
                'organizer_name' => 'Siem Reap Creative Network',
                'organizer_contact' => 'events@siemreap.local',
                'images' => ['https://images.unsplash.com/photo-1511795409834-ef04bbd61622'],
                'is_featured' => true,
                'is_published' => true,
            ],
        );

        Itinerary::updateOrCreate(
            ['slug' => 'classic-siem-reap-2-days'],
            [
                'category_id' => $routes->id,
                'user_id' => $admin->id,
                'title' => 'Classic Siem Reap in 2 Days',
                'summary' => 'A balanced first-visit plan covering Angkor sunrise, local markets, and an easy cultural evening.',
                'duration_days' => 2,
                'budget_level' => BudgetLevel::MODERATE->value,
                'interests' => ['temples', 'food', 'culture'],
                'stops' => [
                    [
                        'day' => 1,
                        'time' => '05:00',
                        'title' => 'Sunrise at Angkor Wat',
                        'notes' => 'Arrive early, bring water, and plan time for the galleries after sunrise.',
                    ],
                    [
                        'day' => 1,
                        'time' => '18:00',
                        'title' => 'Old Market and riverside dinner',
                        'notes' => 'Keep the evening light after a hot temple day.',
                    ],
                    [
                        'day' => 2,
                        'time' => '08:00',
                        'title' => 'Angkor Thom and Ta Prohm',
                        'notes' => 'Start at the South Gate, then move through Bayon before the crowds build.',
                    ],
                ],
                'hero_image' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa',
                'is_featured' => true,
                'is_published' => true,
            ],
        );

        Review::updateOrCreate(
            [
                'user_id' => $traveler->id,
                'place_id' => $angkorWat->id,
            ],
            [
                'rating' => 5,
                'title' => 'Worth the early start',
                'body' => 'The sunrise crowd is real, but the scale and details are unforgettable.',
                'visit_date' => now()->subMonth()->toDateString(),
                'is_approved' => true,
            ],
        );

        Review::updateOrCreate(
            [
                'user_id' => $admin->id,
                'place_id' => $oldMarket->id,
            ],
            [
                'rating' => 4,
                'title' => 'Great first evening stop',
                'body' => 'Easy to combine with dinner and a walk around the center.',
                'visit_date' => now()->subWeeks(2)->toDateString(),
                'is_approved' => true,
            ],
        );

        app(PlaceRatingService::class)->refresh($angkorWat);
        app(PlaceRatingService::class)->refresh($oldMarket);
    }
}
