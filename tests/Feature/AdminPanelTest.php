<?php

use App\Enums\ArticleStatus;
use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Filament\Resources\ReviewResource\Pages\EditReview;
use App\Models\Article;
use App\Models\Author;
use App\Models\Review;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Livewire\Livewire;
use Saade\FilamentLaravelLog\Pages\ViewLog;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    Filament::setCurrentPanel('admin');
});

it('renders the admin login page without the backgrounds plugin', function () {
    get('/admin/login')
        ->assertOk()
        ->assertSee('Login')
        ->assertDontSee('filament-backgrounds')
        ->assertDontSee('swisnl');

    Livewire::test(Login::class)->assertSuccessful();
});

it('renders the article editor', function () {
    $user = User::factory()->create(['is_super' => true]);
    $author = Author::factory()->create([
        'user_id' => $user->id,
        'is_active' => true,
    ]);
    $article = Article::withoutEvents(fn (): Article => Article::factory()->create([
        'author_id' => $author->id,
        'status' => ArticleStatus::PUBLISHED,
        'published_at' => now(),
        'content' => '<p>Hello</p>',
    ]));

    actingAs($user);

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->assertSuccessful()
        ->assertFormFieldExists('content');
});

it('renders the review quote editor', function () {
    $user = User::factory()->create(['is_super' => true]);
    $author = Author::factory()->create([
        'user_id' => $user->id,
        'is_active' => true,
    ]);
    $article = Article::withoutEvents(fn (): Article => Article::factory()->create([
        'author_id' => $author->id,
        'status' => ArticleStatus::PUBLISHED,
        'published_at' => now(),
        'content' => '<p>Hello</p>',
    ]));
    $review = Review::factory()->create([
        'article_id' => $article->id,
        'quote' => '<p>A quote</p>',
    ]);

    actingAs($user);

    Livewire::test(EditReview::class, ['record' => $review->getKey()])
        ->assertSuccessful()
        ->assertFormFieldExists('quote');
});

it('renders the logs page', function () {
    $user = User::factory()->create(['is_super' => true]);

    actingAs($user);

    Livewire::test(ViewLog::class)->assertSuccessful();
});
