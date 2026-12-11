<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class YasminaClient
{
    public function requestToken(): string
    {
        $cachedToken = Cache::get('yasmina.access_token');

        if (is_string($cachedToken) && $cachedToken !== '') {
            return $cachedToken;
        }
        $response = Http::baseUrl(config('yasmina.base_url'))
            ->acceptJson()
            ->timeout(10)
            ->post('/oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => config('yasmina.client_id'),
                'client_secret' => config('yasmina.client_secret'),
            ]);

        if ($response->failed()) {
            throw new RuntimeException('Yasmina token request failed: ' . $response->status());
        }

        $token = $response->json('access_token');

        if (!is_string($token) || $token === '') {
            throw new RuntimeException('Yasmina did not return an access token.');
        }
        $expiresIn = (int) $response->json('expires_in');

        if ($expiresIn > 60) {
            Cache::put('yasmina.access_token', $token, $expiresIn - 60);
        }
        return $token;
    }
    public function getPropertyPrices(array $costs): array
{
    $request = Http::baseUrl(config('yasmina.base_url'))
        ->acceptJson()
        ->timeout(10);

    $response = $request->withToken($this->requestToken())
        ->get('/api/v1/property/prices', $costs);

    if ($response->status() === 401) {
        Cache::forget('yasmina.access_token');

        $response = $request->withToken($this->requestToken())
            ->get('/api/v1/property/prices', $costs);
    }

    $prices = $response->json();

    if (!$response->successful() || !is_array($prices)) {
        throw new RuntimeException('Could not get property prices from Yasmina.');
    }

    return $prices;
}
}
