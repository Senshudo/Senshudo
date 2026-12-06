<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Author;
use App\Models\Media;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('serves a published image with a public cache header', function () {
    $media = imageFor(publishedArticle(), "\xFF\xD8\xFF\x00jpeg");

    get(route('media.show', ['media' => $media->uuid]))
        ->assertOk()
        ->assertHeader('Cache-Control', 'max-age=86400, public')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Content-Security-Policy', "default-src 'none'");
});

it('returns 404 for a draft image when the viewer cannot preview it', function () {
    $article = draftArticle();
    $media = imageFor($article, "\xFF\xD8\xFF\x00jpeg");

    get(route('media.show', ['media' => $media->uuid]))->assertNotFound();

    $intruder = User::factory()->create(['is_super' => false]);
    Author::factory()->create([
        'user_id' => $intruder->id,
        'is_active' => true,
    ]);

    actingAs($intruder)
        ->get(route('media.show', ['media' => $media->uuid]))
        ->assertNotFound();
});

it('serves a draft image to its author with a private cache header', function () {
    $owner = User::factory()->create(['is_super' => false]);
    $author = Author::factory()->create([
        'user_id' => $owner->id,
        'is_active' => true,
    ]);
    $media = imageFor(draftArticle($author), "\xFF\xD8\xFF\x00jpeg");

    actingAs($owner)
        ->get(route('media.show', ['media' => $media->uuid]))
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private');
});

it('returns 404 when the file is not an image', function () {
    $media = imageFor(publishedArticle(), '<html><script>alert(1)</script></html>');

    get(route('media.show', ['media' => $media->uuid]))->assertNotFound();
});

function publishedArticle(): Article
{
    return Article::withoutEvents(fn (): Article => Article::factory()->create([
        'status' => ArticleStatus::PUBLISHED,
        'published_at' => now(),
    ]));
}

function draftArticle(?Author $author = null): Article
{
    $author ??= Author::factory()->create(['is_active' => true]);

    return Article::withoutEvents(fn (): Article => Article::factory()->create([
        'author_id' => $author->id,
        'status' => ArticleStatus::DRAFT,
        'published_at' => now(),
    ]));
}

function imageFor(Article $article, string $contents): Media
{
    Storage::fake('media');

    $media = Media::query()->create([
        'model_type' => $article->getMorphClass(),
        'model_id' => $article->id,
        'uuid' => (string) Str::uuid(),
        'collection_name' => 'thumbnail',
        'name' => 'thumb',
        'file_name' => 'thumb.jpg',
        'mime_type' => 'image/jpeg',
        'disk' => 'media',
        'conversions_disk' => 'media',
        'size' => strlen($contents),
        'manipulations' => [],
        'custom_properties' => [],
        'generated_conversions' => [],
        'responsive_images' => [],
    ]);

    Storage::disk('media')->put($media->getPathRelativeToRoot(''), $contents);

    return $media;
}
