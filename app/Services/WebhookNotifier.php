<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WebhookNotifier
{
    public function notify(string $event, array $payload): bool
    {
        $url = config('muita.webhook_url');
        $secret = config('muita.webhook_secret');

        if (!$url || !$secret) {
            return false;
        }

        $body = array_merge([
            'event' => $event,
            'sent_at' => now()->toIso8601String(),
        ], $payload);

        $signature = hash_hmac('sha256', json_encode($body), $secret);

        $response = Http::timeout(config('muita.webhook_timeout', 5))
            ->withHeaders([
                'X-Signature' => 'v1='.$signature,
                'Signature' => 'v1='.$signature,
            ])
            ->post($url, $body);

        return $response->successful();
    }
}
