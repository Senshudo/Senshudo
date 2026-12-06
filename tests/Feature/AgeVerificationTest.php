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
    ])->assertRedirect(route('video_verification.show', ['video' => 'clip-1']));
});
