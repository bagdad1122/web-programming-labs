<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopicAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_topic(): void
    {
        $this->withHeaders(['X-Forum-Role' => 'user'])
            ->postJson('/topics', [])
            ->assertStatus(403)
            ->assertJson(['status' => 'access_denied']);
    }

    public function test_authenticated_user_can_create_topic(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $category = Category::factory()->create();

        $this->actingAs($user)
            ->postJson('/topics', [
                'category_id' => $category->id,
                'title' => 'New Forum Topic',
                'content' => 'Testing Laravel middleware',
                'status' => 'open',
            ])
            ->assertStatus(201)
            ->assertHeader('X-Security-Policy', 'Enforced')
            ->assertJson(['status' => 'created']);
    }

    public function test_topics_list_is_available(): void
    {
        Topic::factory()->count(3)->create();

        $this->getJson('/topics')
            ->assertStatus(200)
            ->assertJsonCount(3, 'data.data');
    }

    public function test_nonexistent_topic_returns_not_found(): void
    {
        $this->getJson('/topics/999')
            ->assertStatus(404)
            ->assertJson([
                'status' => 'error',
                'message' => 'Topic not found.',
            ]);
    }
}
