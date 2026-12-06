<?php

use App\Models\Channel;

use function Pest\Laravel\postJson;

it('responds to the Twitch webhook challenge', function () {
    $payload = twitchChallengePayload();

    postJson('/webhooks/twitch', $payload, twitchWebhookHeaders($payload, 'webhook_callback_verification'))
        ->assertOk()
        ->assertContent('pogchamp-kappa-360noscope-vohiyo');
});

it('rejects a stale Twitch webhook', function () {
    $payload = twitchChallengePayload();
    $timestamp = now()->subMinutes(11)->utc()->format('Y-m-d\TH:i:s.v\Z');

    postJson('/webhooks/twitch', $payload, twitchWebhookHeaders($payload, 'webhook_callback_verification', $timestamp))
        ->assertInternalServerError();
});

it('rejects a replayed Twitch webhook message id', function () {
    $payload = twitchChallengePayload();
    $headers = twitchWebhookHeaders($payload, 'webhook_callback_verification');

    postJson('/webhooks/twitch', $payload, $headers)->assertOk();

    postJson('/webhooks/twitch', $payload, $headers)->assertInternalServerError();
});

it('does not burn a message id when the signature is wrong', function () {
    $payload = twitchChallengePayload();
    $headers = twitchWebhookHeaders($payload, 'webhook_callback_verification');
    $forged = $headers;
    $forged['Twitch-Eventsub-Message-Signature'] = 'sha256='.str_repeat('ab', 32);

    postJson('/webhooks/twitch', $payload, $forged)->assertInternalServerError();

    postJson('/webhooks/twitch', $payload, $headers)
        ->assertOk()
        ->assertContent('pogchamp-kappa-360noscope-vohiyo');
});

it('marks a channel online and ignores a replay of that notification', function () {
    $channel = Channel::factory()->create([
        'twitch_id' => 12826,
        'is_online' => false,
    ]);

    $payload = [
        'subscription' => [
            'id' => 'f1c2a387-161a-49f9-a165-0f21d7a4e1c4',
            'status' => 'enabled',
            'type' => 'stream.online',
            'version' => '1',
            'condition' => [
                'broadcaster_user_id' => '12826',
            ],
        ],
        'event' => [
            'broadcaster_user_id' => '12826',
        ],
    ];

    $headers = twitchWebhookHeaders($payload, 'notification');

    postJson('/webhooks/twitch', $payload, $headers)->assertOk();

    expect($channel->refresh()->is_online)->toBeTrue();

    postJson('/webhooks/twitch', $payload, $headers)->assertInternalServerError();

    expect($channel->refresh()->is_online)->toBeTrue();
});

/**
 * @return array<string, mixed>
 */
function twitchChallengePayload(): array
{
    return [
        'challenge' => 'pogchamp-kappa-360noscope-vohiyo',
        'subscription' => [
            'id' => 'f1c2a387-161a-49f9-a165-0f21d7a4e1c4',
            'status' => 'webhook_callback_verification_pending',
            'type' => 'stream.online',
            'version' => '1',
            'condition' => [
                'broadcaster_user_id' => '12826',
            ],
            'transport' => [
                'method' => 'webhook',
                'callback' => 'https://example.com/webhooks/callback',
            ],
            'created_at' => '2024-04-18T22:00:00.634234626Z',
        ],
    ];
}

/**
 * @param  array<string, mixed>  $payload
 * @return array<string, string>
 */
function twitchWebhookHeaders(array $payload, string $type, ?string $timestamp = null, ?string $id = null): array
{
    $id ??= (string) str()->uuid();
    $timestamp ??= now()->utc()->format('Y-m-d\TH:i:s.v\Z');
    $signature = 'sha256='.hash_hmac(
        'sha256',
        $id.$timestamp.json_encode($payload),
        (string) config('services.twitch.webhook_secret'),
    );

    return [
        'Twitch-Eventsub-Message-Type' => $type,
        'Twitch-Eventsub-Message-Id' => $id,
        'Twitch-Eventsub-Message-Timestamp' => $timestamp,
        'Twitch-Eventsub-Message-Signature' => $signature,
    ];
}
