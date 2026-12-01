<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdminFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'admin_code' => fake()->unique()->bothify('ADM-??-#####'),
            'permission_level' => fake()->numberBetween(1, 5),
            'department' => 'Moderation',
            'is_super_admin' => false,
        ];
    }
}
