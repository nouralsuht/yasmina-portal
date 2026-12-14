<?php

namespace Tests\Feature;

use App\Models\Policy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['yasmina.base_url' => 'https://yasmina.test']);
        Http::preventStrayRequests();
        Http::fake([
            'yasmina.test/oauth/token' => Http::response([
                'access_token' => 'test-token',
                'expires_in' => 3600,
            ]),
        ]);
    }

    public function test_manager_cannot_compare_prices_lookup_addresses_or_issue_policies(): void
    {
        $this->loginAs('manager');

        $this->getJson('/api/property/prices?property_cost=100000')->assertForbidden();
        $this->getJson('/api/property/address-from-short')->assertForbidden();
        $this->postJson('/api/policies')->assertForbidden();
        Http::assertNothingSent();
    }

    public function test_two_price_requests_use_one_token(): void
    {
        $this->loginAs('agent');
        Http::fake(['yasmina.test/api/v1/property/prices*' => Http::response([])]);

        $this->getJson('/api/property/prices?property_cost=100000')->assertOk();
        $this->getJson('/api/property/prices?property_cost=200000')->assertOk();

        $tokens = Http::recorded(fn ($request) => $request->url() === 'https://yasmina.test/oauth/token');
        $this->assertCount(1, $tokens);
        Http::assertSentCount(3); // One token request and two price requests.
    }

    public function test_prices_are_sorted_cheapest_first(): void
    {
        $this->loginAs('agent');
        Http::fake([
            'yasmina.test/api/v1/property/prices*' => Http::response([
                'medgulf' => ['name' => 'Medgulf', 'price' => 150, 'logo' => '', 'benefits' => []],
                'walaa' => ['name' => 'Walaa', 'price' => 90, 'logo' => '', 'benefits' => []],
            ]),
        ]);

        $this->getJson('/api/property/prices?property_cost=100000')
            ->assertOk()
            ->assertJsonPath('data.0.provider', 'walaa')
            ->assertJsonPath('data.1.provider', 'medgulf');
    }

    public function test_issuing_a_policy_saves_the_payment_details(): void
    {
        $agent = $this->loginAs('agent');
        $this->fakePolicyResponse(201, [
            'id' => 501,
            'price' => 150,
            'payment_link' => 'https://yasmina.test/pay/501',
        ]);

        $this->postJson('/api/policies', $this->policyData())->assertCreated();

        $this->assertDatabaseHas('policies', [
            'agent_id' => $agent->id,
            'yasmina_policy_id' => 501,
            'price' => 150,
            'payment_link' => 'https://yasmina.test/pay/501',
            'status' => 'awaiting_payment',
        ]);
    }

    public function test_yasmina_422_preserves_field_errors(): void
    {
        $this->loginAs('agent');
        $errors = ['personal_details.phone_number' => ['Invalid phone number.']];
        $this->fakePolicyResponse(422, ['details' => $errors]);

        $this->postJson('/api/policies', $this->policyData())
            ->assertUnprocessable()
            ->assertJsonPath('errors', $errors);

        $this->assertDatabaseCount('policies', 0);
    }

    public function test_yasmina_500_returns_a_friendly_error(): void
    {
        $this->loginAs('agent');
        $this->fakePolicyResponse(500, 'Internal failure');

        $this->postJson('/api/policies', $this->policyData())
            ->assertStatus(502)
            ->assertExactJson(['message' => 'Could not issue the policy.']);

        $this->assertDatabaseCount('policies', 0);
    }

    public function test_policy_endpoints_require_sign_in(): void
    {
        $this->getJson('/api/policies')->assertUnauthorized();
        $this->postJson('/api/policies')->assertUnauthorized();
        $this->getJson('/api/policies/1')->assertUnauthorized();
        $this->postJson('/api/policies/501/refresh-payment')->assertUnauthorized();
        Http::assertNothingSent();
    }

    public function test_only_the_owner_and_manager_can_view_and_refresh_a_policy(): void
    {
        $owner = $this->loginAs('agent');
        $link = 'https://yasmina.test/pay/501';
        $this->fakePolicyResponse(201, ['id' => 501, 'price' => 150, 'payment_link' => $link]);
        Http::fake([
            'yasmina.test/api/v1/property/policies/501' => Http::response(['data' => ['status' => 1]]),
        ]);

        $this->postJson('/api/policies', $this->policyData())->assertCreated();
        $policy = Policy::sole();
        $details = "/api/policies/{$policy->id}";
        $refresh = "/api/policies/{$policy->yasmina_policy_id}/refresh-payment";

        $this->loginAs('manager');
        $this->getJson($details)->assertOk()->assertJsonMissingPath('data.payment_link');

        $this->loginAs('agent'); // A different agent.
        $this->getJson($details)->assertForbidden();
        $this->postJson($refresh)->assertForbidden();

        $this->actingAs($owner, 'sanctum');
        $this->getJson($details)->assertOk()->assertJsonPath('data.payment_link', $link);
        $this->postJson($refresh)->assertOk()->assertJsonPath('data.status', 'paid')
            ->assertJsonMissingPath('data.payment_link');
        $this->getJson($details)->assertOk()->assertJsonMissingPath('data.payment_link');

        $this->loginAs('manager');
        $this->getJson($details)->assertOk()->assertJsonPath('data.id', $policy->id);
        $this->postJson($refresh)->assertOk();
    }

    public function test_only_managers_can_view_the_report(): void
    {
        $agent = $this->loginAs('agent');
        $this->getJson('/api/reports/policies')->assertForbidden();

        $this->loginAs('manager');
        $this->getJson('/api/reports/policies')
            ->assertOk()
            ->assertJsonPath('data.0.agent_id', $agent->id);
    }

    private function loginAs(string $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user, 'sanctum');

        return $user;
    }

    private function fakePolicyResponse(int $status, array|string $body): void
    {
        Http::fake([
            'yasmina.test/api/v1/property/policies' => Http::response($body, $status),
        ]);
    }

    private function policyData(): array
    {
        return [
            'insurance_provider' => 'medgulf',
            'property_cost' => 100000,
            'personal_details' => [
                'name' => 'Test Customer',
                'name_ar' => 'عميل تجريبي',
                'email' => 'customer@example.com',
                'phone_number' => '+966500000000',
                'birthdate' => '1990-01-01',
                'gender' => 'M',
                'nationality' => 'SA',
                'nationality_id' => '1000000000',
            ],
            'building_details' => [
                'building_age' => 5,
                'building_type' => 'apartment',
                'apartment_size' => 120,
            ],
            'address' => [
                'street_name' => 'Test Street',
                'district_name' => 'Test District',
                'city_name' => 'Riyadh',
                'building_number' => '1234',
                'unit_number' => '2',
                'zip_code' => '12345',
                'additional_number' => '5678',
            ],
            'iban' => 'SA0000000000000000000000',
            'start_date' => now()->addDay()->toDateString(),
            'has_agreed_to_terms_and_conditions' => true,
        ];
    }
}
