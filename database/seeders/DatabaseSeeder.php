<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Post;
use App\Models\Report;
use App\Models\Role;
use App\Models\Tag;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $userRole = Role::factory()->create(['title' => 'User']);
        $adminRole = Role::factory()->create(['title' => 'Admin']);

        $users = User::factory()->count(10)->create([
            'role_id' => $userRole->id,
        ]);

        $adminUser = User::factory()->create([
            'role_id' => $adminRole->id,
        ]);

        $admin = Admin::factory()->create([
            'user_id' => $adminUser->id,
            'permission_level' => 5,
            'is_super_admin' => true,
        ]);

        $tags = Tag::factory()->count(10)->create();

        foreach (['Technology', 'Gaming', 'Sports', 'Education', 'Movies'] as $name) {
            $category = Category::factory()->create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);

            for ($i = 0; $i < 8; $i++) {
                $topic = Topic::factory()->create([
                    'category_id' => $category->id,
                    'user_id' => $users->random()->id,
                ]);

                $topic->tags()->attach($tags->random(2)->modelKeys());

                Post::factory()->count(2)->create([
                    'topic_id' => $topic->id,
                    'user_id' => $users->random()->id,
                ]);
            }
        }

        for ($i = 0; $i < 5; $i++) {
            Report::factory()->create([
                'user_id' => $users->random()->id,
                'post_id' => Post::inRandomOrder()->firstOrFail()->id,
                'admin_id' => $admin->id,
            ]);
        }
    }
}
