<?php

namespace App\Http\Controllers\WebhookResponse;

use Illuminate\Http\Request;
use Spatie\WebhookClient\WebhookConfig;
use Spatie\WebhookClient\WebhookResponse\RespondsToWebhook;
use Symfony\Component\HttpFoundation\Response;

class TwitchWebhookResponse implements RespondsToWebhook
{
    /**
     * Respond to a valid webhook.
     */
    public function respondToValidWebhook(Request $request, WebhookConfig $config): Response
    {
        if (in_array($request->header('twitch-eventsub-message-type'), ['webhook_callback_verification', 'webhook_callback_verification_pending'], true)) {
            $challenge = $request->input('challenge');

            abort_unless(is_string($challenge), Response::HTTP_BAD_REQUEST);

            return response($challenge, Response::HTTP_OK, [
                'Content-Type' => 'text/plain',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return response()->json(['message' => 'ok']);
    }
}
