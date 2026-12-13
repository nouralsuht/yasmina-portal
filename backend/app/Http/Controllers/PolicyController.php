<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListPoliciesRequest;
use Illuminate\Http\Request;
use App\Http\Requests\StorePolicyRequest;
use Illuminate\Http\JsonResponse;
use App\Models\Policy;
use App\Services\YasminaClient;
use Illuminate\Http\Client\ConnectionException;
use App\Http\Resources\PolicyResource;
use App\Http\Resources\PolicyDetailsResource;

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
            return response()->json([
                'message' => 'Could not connect to Yasmina.'
            ], 502);
        }

        if ($response->status() === 422) {
            return response()->json([
                'message' => $response->json('message') ?: 'Yasmina rejected some policy details.',
                'errors' => $response->json('details') ?? $response->json('errors') ?? [],
            ], 422);
        }

        if (! $response->successful()) {
            return response()->json(['message' => 'Could not issue the policy.'], 502);
        }

        $issuedPolicy = $response->json();

        if (!isset($issuedPolicy['id'], $issuedPolicy['price'])) {
            return response()->json([
                'message' => 'Yasmina returned an incomplete policy response.'
            ], 502);
        }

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
        } catch (ConnectionException | RuntimeException $e) {
            return response()->json(['message' => 'Could not reach Yasmina.'], 502);
        }

        if ($response->failed()) {
            return response()->json(['message' => 'Could not verify payment.'], 502);
        }

        $policy->update([
            'status' => $response->json('data.status') === 1
                ? 'paid'
                : $policy->status,
            'policy_url' => $response->json('data.policy_url') ?? $policy->policy_url,
            'invoice_url' => $response->json('data.invoice_url') ?? $policy->invoice_url,
        ]);

        return new PolicyResource($policy);
    }
    public function index(ListPoliciesRequest $request)
    {
        $user = $request->user();
        $filters = $request->validated();
        $query = Policy::query();

        if ($user->role === 'agent') {
            $query->where('agent_id', $user->id);
        } elseif (isset($filters['agent_id'])) {
            $query->where('agent_id', $filters['agent_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($matches) use ($search) {
                $matches->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_nationality_id', $search);
                if (ctype_digit($search)) {
                    $matches->orWhere('id', $search);
                }
            });
        }

        return PolicyResource::collection(
            $query->orderByDesc('id')->paginate(10)->withQueryString()
        );
    }
    public function show(Request $request, Policy $policy): PolicyDetailsResource
    {
        $user = $request->user();

        abort_unless(
            $user->role === 'manager'
                || ($user->role === 'agent' && (int) $policy->agent_id === (int) $user->id),
            403
        );

        return new PolicyDetailsResource($policy);
    }
}
