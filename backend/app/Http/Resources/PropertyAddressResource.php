<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyAddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'building_number' => $this->resource['building_number'],
            'zip_code' => $this->resource['zip_code'],
            'additional_number' => $this->resource['additional_number'],
            'street_name' => $this->resource['street_name'],
            'district_name' => $this->resource['district_name'],
            'city_name' => $this->resource['city_name'],
        ];
    }
}
