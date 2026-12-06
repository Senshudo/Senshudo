<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Author;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\get;

it('renders public news, author, and review pages', function () {
    $author = Author::factory()->create([
        'is_active' => true,
        'slug' => 'verify-author',
    ]);

    $article = Article::withoutEvents(fn (): Article => Article::factory()->create([
        'author_id' => $author->id,
        'status' => ArticleStatus::PUBLISHED,
        'published_at' => now(),
        'slug' => 'verify-article',
        'title' => 'Verify Article',
        'content' => '<p>Hello</p>',
        'is_featured' => true,
    ]));

    get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('index')
        ->where('route', 'home'));

    get('/news')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('news/index')
        ->where('route', 'news.index'));

    get('/reviews')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('news/index')
        ->where('route', 'reviews'));

    get('/news/'.$article->slug)->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('news/view')
        ->where('route', 'news.show')
        ->where('article.slug', 'verify-article')
        ->where('article.author.slug', 'verify-author'));

    get('/author/'.$author->slug)->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('news/author')
        ->where('route', 'author')
        ->where('author.slug', 'verify-author'));
});
