<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /** Define the model's default state. */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            // Generate an Indonesian-style phone number matching the login regex:
            // 08 + [1-9] + 6 to 11 digits (e.g. 081234567890).
            'phone' => fake()->unique()->numerify('08##########'),
        ];
    }
}
