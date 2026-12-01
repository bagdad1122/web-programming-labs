<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'topic_id' => Topic::factory(),
            'user_id' => User::factory(),
            'content' => fake()->paragraph(),
            'is_edited' => fake()->boolean(20),
        ];
    }
}
