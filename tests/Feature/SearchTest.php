<?php

use App\Enums\ArticleStatus;
use App\Models\Article;

use function Pest\Laravel\getJson;

beforeEach(function () {
    config(['scout.driver' => 'collection']);
});

it('returns 422 when the search term is missing', function () {
    getJson('/api/search')->assertUnprocessable()->assertJsonValidationErrors('q');
});

it('returns 422 when the search term is longer than 100 characters', function () {
    getJson('/api/search?q='.str_repeat('a', 101))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('q');
});

it('returns 422 when the search term is not a string', function () {
    getJson('/api/search?q[]=published')
        ->assertUnprocessable()
        ->assertJsonValidationErrors('q');
});

it('returns 422 when the search term is blank', function () {
    getJson('/api/search?q='.urlencode('   '))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('q');
});

it('returns published articles and omits drafts', function () {
    Article::withoutEvents(function (): void {
        Article::factory()->create([
            'status' => ArticleStatus::PUBLISHED,
            'published_at' => now(),
            'slug' => 'public-result',
            'title' => 'Zephyrquill public',
        ]);

        Article::factory()->create([
            'status' => ArticleStatus::DRAFT,
            'published_at' => now(),
            'slug' => 'secret-result',
            'title' => 'Zephyrquill secret',
        ]);
    });

    getJson('/api/search?q=Zephyrquill')
        ->assertOk()
        ->assertJsonFragment(['slug' => 'public-result'])
        ->assertJsonMissing(['slug' => 'secret-result']);
});
