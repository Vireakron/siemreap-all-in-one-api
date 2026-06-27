<?php

namespace Tests\Feature\Api;

use App\Enums\CategoryType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_receive_token(): void
    {
        User::factory()->create([
            'email' => 'traveler@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'traveler@example.com',
            'password' => 'password',
            'device_name' => 'postman',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.user.email', 'traveler@example.com')
            ->assertJsonPath('data.token.type', 'Bearer')
            ->assertJsonStructure(['data' => ['token' => ['plain_text']]]);
    }

    public function test_admin_routes_require_admin_user(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/v1/admin/categories', [
            'type' => CategoryType::PLACE->value,
            'name' => 'Hidden Gems',
        ]);

        $response->assertForbidden();
    }

    public function test_admin_can_create_category(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $response = $this->postJson('/api/v1/admin/categories', [
            'type' => CategoryType::PLACE->value,
            'name' => 'Hidden Gems',
            'description' => 'Small local places worth discovering.',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.slug', 'hidden-gems');

        $this->assertDatabaseHas('categories', [
            'slug' => 'hidden-gems',
        ]);
    }

    public function test_category_validation_reports_errors(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $response = $this->postJson('/api/v1/admin/categories', [
            'type' => 'unknown',
            'name' => '',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type', 'name']);
    }
}
