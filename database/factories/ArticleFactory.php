<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Article;
use App\Models\Author;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => Author::factory(),
            'event_id' => Event::factory(),
            'title' => fake()->sentence(),
            'slug' => fake()->unique()->slug(),
            'excerpt' => fake()->paragraph(),
            'content' => fake()->paragraphs(3, true),
            'keywords' => fake()->words(3, true),
            'sources' => ['https://example.com/source1', 'https://example.com/source2'],
            'is_featured' => fake()->boolean(),
            'status' => fake()->randomElement(['draft', 'review', 'published', 'scheduled']),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'scheduled_for' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
