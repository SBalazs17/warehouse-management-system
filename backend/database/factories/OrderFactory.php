<?php

namespace Database\Factories;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d 12:00:00');
        $days = rand(1, 14);

        $notes = [
            'Morning delivery.',
            'Phone confirmation required.',
            'Afternoon collection.',
        ];

        return [
            'partner_id' => Partner::inRandomOrder()->first()->id,
            'user_id' => User::inRandomOrder()->first()->id,
            'status' => 'pending',
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
            'expected_date' => date('Y-m-d', strtotime($createdAt . " +$days days")),
            'notes' => $days === 1
                ? 'Sürgős rendelés.'
                : fake()->optional(0.2)->randomElement($notes),
        ];
    }
}
