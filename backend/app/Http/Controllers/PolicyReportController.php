<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PolicyReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'manager', 403);

        $agents = User::query()
            ->where('role', 'agent')
            ->select(['id', 'name'])
            ->withCount([
                'policies as issued_count',
                'policies as paid_count' => fn ($query) => $query->where('status', 'paid'),
            ])
            ->withSum(
                ['policies as paid_total' => fn ($query) => $query->where('status', 'paid')],
                'price'
            )
            ->orderBy('name')
            ->get()
            ->map(fn (User $agent) => [
                'agent_id' => $agent->id,
                'agent_name' => $agent->name,
                'issued_count' => (int) $agent->issued_count,
                'paid_count' => (int) $agent->paid_count,
                'paid_total' => (string) ($agent->paid_total ?? '0.00'),
            ]);

        return response()->json(['data' => $agents]);
    }
}