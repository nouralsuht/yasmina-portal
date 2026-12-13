<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class PolicyDetailsResource extends PolicyResource
{
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'customer_nationality_id' => $this->customer_nationality_id,
            'personal_details' => $this->personal_details,
            'building_details' => $this->building_details,
            'address' => $this->address,
            'property_cost' => $this->property_cost,
            'contents_cost' => $this->contents_cost,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}