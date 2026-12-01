<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TopicFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'title' => fake()->sentence(5),
            'content' => fake()->paragraph(),
            'status' => fake()->randomElement(['open', 'closed']),
            'is_pinned' => fake()->boolean(10),
        ];
    }
}
