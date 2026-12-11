<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyPricesRequest;
use App\Services\YasminaClient;
use App\Http\Resources\PropertyPriceResource;
use Illuminate\Http\Request;

class PropertyPriceController extends Controller
{
    //
    public function index(PropertyPricesRequest $request, YasminaClient $yasmina)
    {
        $costs = array_filter(
            $request->validated(), //gives you the fields that passed validation.
            fn($value) => $value !== null //keep this value if it isn't null.”
        );

        $prices = $yasmina->getPropertyPrices($costs); //Fetch the offers

        $offers = collect($prices)
            ->map(fn($offer, $provider) => array_merge($offer, ['provider' => $provider]))
            ->sortBy('price', SORT_NUMERIC)
            ->values();

        return PropertyPriceResource::collection($offers);
    }
}
