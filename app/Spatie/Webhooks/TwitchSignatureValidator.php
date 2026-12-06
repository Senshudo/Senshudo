<?php

namespace App\Spatie\Webhooks;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Spatie\WebhookClient\Exceptions\InvalidConfig;
use Spatie\WebhookClient\SignatureValidator\SignatureValidator;
use Spatie\WebhookClient\WebhookConfig;
use Throwable;

class TwitchSignatureValidator implements SignatureValidator
{
    public function isValid(Request $request, WebhookConfig $config): bool
    {
        $signature = $request->header('Twitch-Eventsub-Message-Signature');
        $timestamp = $request->header('Twitch-Eventsub-Message-Timestamp');
        $messageId = $request->header('Twitch-Eventsub-Message-Id');

        if (! is_string($signature) || ! is_string($timestamp) || ! is_string($messageId)) {
            return false;
        }

        $signingSecret = $config->signingSecret;

        throw_if(! is_string($signingSecret) || $signingSecret === '' || $signingSecret === '0', InvalidConfig::signingSecretNotSet());

        if (! $this->timestampIsFresh($timestamp)) {
            return false;
        }

        $message = $messageId.$timestamp.$request->getContent();
        $computedSignature = 'sha256='.hash_hmac('sha256', $message, $signingSecret);

        if (! hash_equals($computedSignature, $signature)) {
            return false;
        }

        return Cache::add('twitch-eventsub:'.hash('sha256', $messageId), true, now()->addMinutes(10));
    }

    private function timestampIsFresh(string $timestamp): bool
    {
        try {
            $sentAt = CarbonImmutable::parse($timestamp);
        } catch (Throwable) {
            return false;
        }

        return $sentAt->between(now()->subMinutes(10), now()->addMinutes(10));
    }
}
