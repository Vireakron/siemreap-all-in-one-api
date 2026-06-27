<?php

namespace Tests\Feature\Api;

use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReviewModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_submit_review_for_moderation(): void
    {
        $user = User::factory()->create();
        $place = Place::factory()->create(['slug' => 'angkor-wat']);

        Sanctum::actingAs($user, ['reviews:create']);

        $response = $this->postJson('/api/v1/places/angkor-wat/reviews', [
            'rating' => 5,
            'title' => 'Beautiful sunrise',
            'body' => 'Worth waking up early for.',
            'visit_date' => now()->subDay()->toDateString(),
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.is_approved', false);

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'place_id' => $place->id,
            'rating' => 5,
            'is_approved' => false,
        ]);
    }

    public function test_admin_approval_refreshes_place_rating(): void
    {
        $review = Review::factory()->create([
            'rating' => 5,
            'is_approved' => false,
        ]);

        Sanctum::actingAs(User::factory()->admin()->create());

        $response = $this->patchJson("/api/v1/admin/reviews/{$review->id}", [
            'is_approved' => true,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.is_approved', true);

        $this->assertDatabaseHas('places', [
            'id' => $review->place_id,
            'reviews_count' => 1,
            'average_rating' => 5,
        ]);
    }
}
