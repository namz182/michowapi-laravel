<?php

namespace MichoTech\WApi\Resources;

use Illuminate\Http\Request;
use MichoTech\WApi\MichoWapi;

class WebhookResource
{
    public function __construct(protected MichoWapi $client) {}

    /**
     * Verify the HMAC-SHA256 signature on an incoming webhook request.
     *
     * MichoWAPI signs payloads with the secret you configure in your session
     * settings and sends it as the X-WApi-Signature header.
     *
     * Returns true if no secret is configured (open mode).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string|null  $secret  Pass a secret directly, or it reads from config
     */
    public function verify(Request $request, ?string $secret = null): bool
    {
        $secret = $secret ?? config('michowapi.webhook_secret');

        if (empty($secret)) {
            return true;
        }

        $signature = $request->header('X-WApi-Signature');

        if (! $signature) {
            return false;
        }

        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Parse an incoming webhook payload into a normalized array.
     *
     * Returns a consistent shape regardless of the event type:
     *
     * [
     *   'event'      => 'message.received',
     *   'session_id' => 1,
     *   'timestamp'  => '2026-03-08T10:30:00Z',
     *   'data'       => [...],
     *   'raw'        => [...],
     * ]
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function parse(Request $request): array
    {
        $payload = $request->json()->all();

        return [
            'event'      => $payload['event']      ?? 'unknown',
            'session_id' => $payload['session_id'] ?? null,
            'timestamp'  => $payload['timestamp']  ?? null,
            'data'       => $payload['data']        ?? [],
            'raw'        => $payload,
        ];
    }

    /**
     * Determine whether a parsed webhook event is an inbound message.
     */
    public function isIncoming(array $parsed): bool
    {
        return $parsed['event'] === 'message.received';
    }

    /**
     * Determine whether a parsed webhook event is a session status change.
     */
    public function isSessionEvent(array $parsed): bool
    {
        return in_array($parsed['event'], ['session.connected', 'session.disconnected'], true);
    }
}
