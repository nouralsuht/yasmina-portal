<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyPricesRequest;
use App\Services\YasminaClient;
use App\Http\Resources\PropertyPriceResource;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class PropertyPriceController extends Controller
{
    //
    public function index(PropertyPricesRequest $request, YasminaClient $yasmina)
    {
        $costs = array_filter(
            $request->validated(), //gives you the fields that passed validation.
            fn($value) => $value !== null //keep this value if it isn't null.”
        );

        try {
            $prices = $yasmina->getPropertyPrices($costs);
        } catch (ConnectionException | RuntimeException $e) {
            return response()->json([
                'message' => 'Could not load prices. Please try again.'
            ], 502);
        }
        $offers = collect($prices)
            ->map(fn($offer, $provider) => array_merge($offer, ['provider' => $provider]))
            ->sortBy('price', SORT_NUMERIC)
            ->values();

        return PropertyPriceResource::collection($offers);
    }
}
