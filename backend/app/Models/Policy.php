<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = [
        'agent_id',
        'yasmina_policy_id',
        'customer_name',
        'customer_nationality_id',
        'personal_details',
        'building_details',
        'address',
        'insurance_provider',
        'property_cost',
        'contents_cost',
        'price',
        'start_date',
        'status',
        'payment_link',
        'policy_url',
        'invoice_url',
    ];

    protected function casts(): array
    {
        return [
            'personal_details' => 'array',
            'building_details' => 'array',
            'address' => 'array',
            'property_cost' => 'decimal:2',
            'contents_cost' => 'decimal:2',
            'price' => 'decimal:2',
            'start_date' => 'date',
        ];
    }
}