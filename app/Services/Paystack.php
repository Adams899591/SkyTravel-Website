<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class Paystack
{
    private const BASE = 'https://api.paystack.co';

    /** Naira per 1 US dollar (set USD_NGN_RATE in .env). */
    public function rate(): float
    {
        return max(1.0, (float) config('services.paystack.usd_ngn_rate', 1500));
    }

    public function toNaira(float $usd): float
    {
        return round($usd * $this->rate(), 2);
    }

    /** Starts a transaction on Paystack and returns its data (access_code, authorization_url, reference). */
    public function initialize(array $payload): array
    {
        $response = $this->client()->post(self::BASE . '/transaction/initialize', $payload);

        if (! $response->successful() || ! $response->json('status')) {
            throw new RuntimeException('Paystack initialize failed: ' . $response->body());
        }

        return $response->json('data');
    }

    /** Asks Paystack what really happened to a transaction. */
    public function verify(string $reference): array
    {
        $response = $this->client()->get(self::BASE . '/transaction/verify/' . rawurlencode($reference));

        if (! $response->successful() || ! $response->json('status')) {
            throw new RuntimeException('Paystack verify failed: ' . $response->body());
        }

        return $response->json('data');
    }

    private function client()
    {
        $secret = config('services.paystack.secret');

        if (! $secret) {
            throw new RuntimeException('PAYSTACK_SECRET_KEY is not set.');
        }

        return Http::withToken($secret)->acceptJson()->timeout(25);
    }
}
