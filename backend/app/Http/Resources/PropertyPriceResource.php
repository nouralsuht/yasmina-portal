<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyPriceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
    'provider' => $this->resource['provider'],
    'name' => $this->resource['name'],
    'logo' => $this->resource['logo'],
    'benefits' => $this->resource['benefits'],
    'deductible_percentage' => $this->resource['deductible_percentage'] ?? null,
    'minimum_deductible' => $this->resource['minimum_deductible'] ?? null,
    'price' => $this->resource['price'],
];
    }
}
