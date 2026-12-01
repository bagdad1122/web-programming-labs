<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Tag;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopicDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_topics_with_relations(): void
    {
        $category = Category::factory()->create([
            'name' => 'Technology',
        ]);

        $topic = Topic::factory()->create([
            'category_id' => $category->id,
            'title' => 'Laravel Programming',
        ]);

        $tag = Tag::factory()->create();

        $topic->tags()->attach($tag->id);

        $this->getJson('/topics')
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'Laravel Programming'])
            ->assertJsonFragment(['name' => 'Technology'])
            ->assertJsonFragment(['name' => $tag->name]);
    }

    public function test_can_create_topic_with_category_and_tags_in_database(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $payload = [
            'category_id' => $category->id,
            'title' => 'New Laravel Topic',
            'content' => 'Testing Eloquent ORM relationships',
            'status' => 'open',
            'tags' => $tags->modelKeys(),
        ];

        $response = $this->actingAs($user)
            ->postJson('/topics', $payload);

        $response->assertStatus(201);

        $topicId = $response->json('data.id');

        $this->assertDatabaseHas('topics', [
            'id' => $topicId,
            'title' => 'New Laravel Topic',
            'category_id' => $category->id,
            'user_id' => $user->id,
        ]);

        foreach ($tags as $tag) {
            $this->assertDatabaseHas('tag_topic', [
                'topic_id' => $topicId,
                'tag_id' => $tag->id,
            ]);
        }

        $this->assertDatabaseHas('posts', [
            'topic_id' => $topicId,
            'user_id' => $user->id,
            'content' => $payload['content'],
        ]);
    }

    public function test_can_update_topic_tags_using_sync(): void
    {
        $user = User::factory()->create(['status' => 'active']);

        $topic = Topic::factory()->create([
            'user_id' => $user->id,
        ]);

        $tags = Tag::factory()->count(2)->create();

        $topic->tags()->attach($tags[0]->id);

        $this->actingAs($user)
            ->patchJson('/topics/'.$topic->id, [
                'tags' => [$tags[1]->id],
            ])
            ->assertStatus(200);

        $this->assertDatabaseMissing('tag_topic', [
            'topic_id' => $topic->id,
            'tag_id' => $tags[0]->id,
        ]);

        $this->assertDatabaseHas('tag_topic', [
            'topic_id' => $topic->id,
            'tag_id' => $tags[1]->id,
        ]);
    }
}
