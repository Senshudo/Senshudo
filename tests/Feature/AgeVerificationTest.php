<?php

use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('renders the age verification form', function () {
    get('/embed/video_verification?vid=clip-1')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('embed/age-verification')
            ->where('route', 'video_verification.index')
            ->where('video', 'clip-1'));
});

it('redirects to the video after a valid age verification post', function () {
    post('/embed/video_verification', [
        'video' => 'clip-1',
        'date_of_birth' => now()->subYears(20)->format('d-m-Y'),
    ])->assertRedirectToRoute('video_verification.show', ['video' => 'clip-1'])
        ->assertCookie('ageVerified', 'true');
});

it('returns 404 when the video id contains url characters', function () {
    get('/embed/video_verification?vid=clip-1?autoplay=1')->assertNotFound();

    post('/embed/video_verification', [
        'video' => 'clip-1?autoplay=1',
        'date_of_birth' => now()->subYears(20)->format('d-m-Y'),
    ])->assertSessionHasErrors([
        'video' => 'The video id is not valid',
    ]);
});

it('redirects to age verification when the video is opened directly', function () {
    get('/embed/video_verification/clip-1')
        ->assertRedirectToRoute('video_verification.index', ['vid' => 'clip-1']);
});

it('renders the video after the age cookie is set', function () {
    $this->withCookie('ageVerified', 'true')
        ->get('/embed/video_verification/clip-1')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('embed/video')
            ->where('video', 'clip-1'));
});
