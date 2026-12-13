<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressLookupRequest;
use App\Http\Resources\PropertyAddressResource;
use App\Services\YasminaClient;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class PropertyAddressController extends Controller
{
    //
    public function show(AddressLookupRequest $request, YasminaClient $yasmina)
    {
        $shortCode = strtoupper($request->validated('short_address'));
        try {
            $address = $yasmina->getAddressByShortCode($shortCode);
        } catch (ConnectionException | RuntimeException $e) {
            return response()->json([
                'message' => 'Could not load the address. Please try again.'
            ], 502);
        }
        if ($address === null) {
            return response()->json([
                'message' => 'Address not found. Enter it manually.'
            ], 404);
        }
        return new PropertyAddressResource($address);
    }
}
