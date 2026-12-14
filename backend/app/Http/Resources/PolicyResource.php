<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PolicyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'price' => $this->price,
            'status' => $this->status,
            'payment_link' => $this->when(
                $this->status === 'awaiting_payment'
                && $request->user()->role === 'agent'
                && (int) $this->agent_id === (int) $request->user()->id,
                $this->payment_link
            ),
            'agent_id' => $this->agent_id,
            'customer_name' => $this->customer_name,
            'insurance_provider' => $this->insurance_provider,
            'start_date' => $this->start_date?->toDateString(),
            'policy_url' => $this->policy_url,
            'invoice_url' => $this->invoice_url,
            'yasmina_policy_id' => $this->yasmina_policy_id,
        ];
    }
}
