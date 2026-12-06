<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Article;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'article_id' => Article::factory(),
            'oneliner' => fake()->sentence(),
            'quote' => fake()->sentence(),
            'overall' => fake()->numberBetween(1, 10),
            'graphics' => fake()->numberBetween(1, 10),
            'story' => fake()->numberBetween(1, 10),
            'gameplay' => fake()->numberBetween(1, 10),
        ];
    }
}
