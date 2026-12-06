<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Author;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('hides an unpublished article from guests', function () {
    $author = Author::factory()->create(['is_active' => true]);
    $article = Article::withoutEvents(fn (): Article => Article::factory()->create([
        'author_id' => $author->id,
        'status' => ArticleStatus::DRAFT,
        'published_at' => now(),
        'slug' => 'secret-draft',
        'title' => 'Embargoed Draft Title',
    ]));

    get('/news/'.$article->slug)->assertNotFound();

    get('/news')->assertOk()->assertDontSee('Embargoed Draft Title');

    get('http://amp.senshudo.dev/'.$article->slug)->assertNotFound();
});

it('hides an unpublished article from another author', function () {
    $author = Author::factory()->create(['is_active' => true]);
    $article = Article::withoutEvents(fn (): Article => Article::factory()->create([
        'author_id' => $author->id,
        'status' => ArticleStatus::DRAFT,
        'published_at' => now(),
        'slug' => 'secret-draft',
    ]));

    $intruder = User::factory()->create(['is_super' => false]);
    Author::factory()->create([
        'user_id' => $intruder->id,
        'is_active' => true,
    ]);

    actingAs($intruder)
        ->get('/news/'.$article->slug)
        ->assertNotFound();
});

it('shows an unpublished article to its author', function () {
    $owner = User::factory()->create(['is_super' => false]);
    $author = Author::factory()->create([
        'user_id' => $owner->id,
        'is_active' => true,
    ]);
    $article = Article::withoutEvents(fn (): Article => Article::factory()->create([
        'author_id' => $author->id,
        'status' => ArticleStatus::DRAFT,
        'published_at' => now(),
        'slug' => 'secret-draft',
    ]));

    actingAs($owner)
        ->get('/news/'.$article->slug)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('news/view')
            ->where('article.slug', 'secret-draft'));
});

it('shows an unpublished article to a super user', function () {
    $author = Author::factory()->create(['is_active' => true]);
    $article = Article::withoutEvents(fn (): Article => Article::factory()->create([
        'author_id' => $author->id,
        'status' => ArticleStatus::DRAFT,
        'published_at' => now(),
        'slug' => 'secret-draft',
    ]));

    $super = User::factory()->create(['is_super' => true]);

    actingAs($super)
        ->get('/news/'.$article->slug)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('news/view')
            ->where('article.slug', 'secret-draft'));
});
