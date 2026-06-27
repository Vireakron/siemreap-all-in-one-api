<?php

namespace Tests\Feature\Api;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Place;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_api_metadata(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertJsonPath('data.version', 'v1')
            ->assertJsonPath('data.status', 'online');
    }

    public function test_places_index_returns_only_published_places(): void
    {
        Place::factory()->create(['name' => 'Published Place', 'is_published' => true]);
        Place::factory()->create(['name' => 'Draft Place', 'is_published' => false]);

        $response = $this->getJson('/api/v1/places');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Published Place');
    }

    public function test_categories_can_be_filtered_by_type(): void
    {
        Category::factory()->create([
            'type' => CategoryType::PLACE->value,
            'name' => 'Temples',
            'slug' => 'temples',
        ]);

        Category::factory()->create([
            'type' => CategoryType::EVENT->value,
            'name' => 'Festivals',
            'slug' => 'festivals',
        ]);

        $response = $this->getJson('/api/v1/categories?type=place');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'temples');
    }
}
