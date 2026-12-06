<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Channel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Channel>
 */
class ChannelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'twitch_id' => fake()->unique()->numerify('########'),
            'channel_name' => fake()->unique()->userName(),
            'is_online' => fake()->boolean(),
            'online_webhook_id' => fake()->uuid(),
            'offline_webhook_id' => fake()->uuid(),
        ];
    }
}
