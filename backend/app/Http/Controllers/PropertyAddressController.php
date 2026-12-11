<?php

namespace App\Http\Controllers;
use App\Http\Requests\AddressLookupRequest;
use App\Http\Resources\PropertyAddressResource;
use App\Services\YasminaClient;
use Illuminate\Http\Request;

class PropertyAddressController extends Controller
{
    //
    public function show(AddressLookupRequest $request, YasminaClient $yasmina)
{
    $shortCode = strtoupper($request->validated('short_address'));
    $address = $yasmina->getAddressByShortCode($shortCode);

    abort_if($address === null, 404, 'Address not found. Enter it manually.');

    return new PropertyAddressResource($address);
}
}
