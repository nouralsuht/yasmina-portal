<?php

namespace App\Services;
use Illuminate\Http\Client\Response;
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
    $response = $this->authenticatedRequest(
        'GET',
        '/api/v1/property/prices',
        ['query' => $costs]
    );

    $prices = $response->json();

    if (!$response->successful() || !is_array($prices)) {
        throw new RuntimeException('Could not get property prices from Yasmina.');
    }

    return $prices;
}

public function getAddressByShortCode(string $shortCode): ?array
{
    $response = $this->authenticatedRequest(
        'GET',
        '/api/v1/property/address-from-short',
        ['query' => ['short_address' => $shortCode]]
    );

    if (in_array($response->status(), [400, 404], true)) {
        return null;
    }

    $address = $response->json();

    if (!$response->successful() || !is_array($address)) {
        throw new RuntimeException('Could not look up the address from Yasmina.');
    }

    return $address;
}

public function issuePolicy(array $payload): Response
{
    return $this->authenticatedRequest(
        'POST',
        '/api/v1/property/policies',
        ['json' => $payload]
    );
}

private function authenticatedRequest(string $method, string $path, array $options): Response
{
    $request = Http::baseUrl(config('yasmina.base_url'))
        ->acceptJson()
        ->timeout(10);

    $response = $request->withToken($this->requestToken())
        ->send($method, $path, $options);

    if ($response->status() === 401) {
        Cache::forget('yasmina.access_token');

        $response = $request->withToken($this->requestToken())
            ->send($method, $path, $options);
    }

    return $response;
}
public function getPolicy(int $yasminaPolicyId): Response
{
    return $this->authenticatedRequest(
        'GET',
        "/api/v1/property/policies/{$yasminaPolicyId}",
        []
    );
}

 }
