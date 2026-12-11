<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePolicyRequest;
use Illuminate\Http\JsonResponse;
use App\Models\Policy;
use App\Services\YasminaClient;
use Illuminate\Http\Client\ConnectionException;
use App\Http\Resources\PolicyResource;
use RuntimeException;

class PolicyController extends Controller
{
    //
    public function store(StorePolicyRequest $request, YasminaClient $yasmina)
    {
        $data = $request->validated();
        $data['redirect_url'] = config('yasmina.payment_return_url');

        try {
            $response = $yasmina->issuePolicy($data);
        } catch (ConnectionException | RuntimeException $exception) {
            abort(502, 'Could not connect to Yasmina.');
        }

        if ($response->status() === 422) {
            return response()->json([
                'message' => $response->json('message') ?: 'Yasmina rejected some policy details.',
                'errors' => $response->json('details') ?? $response->json('errors') ?? [],
            ], 422);
        }

        abort_unless($response->successful(), 502, 'Could not issue the policy.');

        $issuedPolicy = $response->json();

        abort_unless(
            isset($issuedPolicy['id'], $issuedPolicy['price']),
            502,
            'Yasmina returned an incomplete policy response.'
        );

        $policy = Policy::create([
            'agent_id' => $request->user()->id,
            'yasmina_policy_id' => $issuedPolicy['id'],
            'customer_name' => $data['personal_details']['name'],
            'customer_nationality_id' => $data['personal_details']['nationality_id'],
            'personal_details' => $data['personal_details'],
            'building_details' => $data['building_details'],
            'address' => $data['address'],
            'insurance_provider' => $data['insurance_provider'],
            'property_cost' => $data['property_cost'] ?? null,
            'contents_cost' => $data['contents_cost'] ?? null,
            'price' => $issuedPolicy['price'],
            'start_date' => $data['start_date'],
            'status' => 'awaiting_payment',
            'payment_link' => $issuedPolicy['payment_link'] ?? null,
        ]);

        return (new PolicyResource($policy))->response()->setStatusCode(201);
    }
    public function refreshPayment(
    Request $request,
    int $yasminaPolicyId,
    YasminaClient $yasmina
): PolicyResource|JsonResponse {
    $policy = Policy::where('yasmina_policy_id', $yasminaPolicyId)->firstOrFail();
    $user = $request->user();

    abort_unless($user->role === 'manager' || $policy->agent_id == $user->id, 403);

    try {
        $response = $yasmina->getPolicy($yasminaPolicyId);
    } catch (ConnectionException) {
        return response()->json(['message' => 'Could not reach Yasmina.'], 502);
    }

    if ($response->failed()) {
        return response()->json(['message' => 'Could not verify payment.'], 502);
    }

   if ($response->json('data.status') === 1) {
    $policy->update(['status' => 'paid']);
}

    return new PolicyResource($policy);
}
}
