<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class TopicAccessTest extends TestCase
{
    public function test_request_without_role_header_is_blocked(): void
    {
        $response = $this->postJson('/topics', [
            'title' => 'New Forum Topic',
            'content' => 'Testing Laravel middleware',
            'status' => 'open',
            'createdAt' => '2026-12-01',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'status' => 'access_denied',
            ]);
    }

    public function test_request_with_valid_role_passes_middleware(): void
    {
        $response = $this->withHeaders([
            'X-Forum-Role' => 'user',
        ])->postJson('/topics', [
            'title' => 'New Forum Topic',
            'content' => 'Testing Laravel middleware',
            'status' => 'open',
            'createdAt' => '2026-12-01',
        ]);

        $response->assertStatus(201)
            ->assertHeader('X-Security-Policy', 'Enforced')
            ->assertJson([
                'status' => 'created',
            ]);
    }

    public function test_topics_list_is_available(): void
    {
        $this->getJson('/topics')
            ->assertStatus(200)
            ->assertJsonCount(3, 'data');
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
