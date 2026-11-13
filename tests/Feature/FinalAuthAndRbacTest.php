<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinalAuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Web and Sanctum API login authentication flows.
     */
    public function test_web_and_api_authentication_with_valid_and_invalid_credentials(): void
    {
        // 1. Web login with valid credentials
        $webLoginResponse = $this->post('/login', [
            'email' => 'admin@saniatrace.test',
            'password' => 'password',
        ]);
        $webLoginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // Logout
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // 2. Web login with invalid credentials
        $webInvalidResponse = $this->post('/login', [
            'email' => 'admin@saniatrace.test',
            'password' => 'wrong-secret-1234',
        ]);
        $webInvalidResponse->assertSessionHasErrors('email');
        $this->assertGuest();

        // 3. API login with valid credentials returns Bearer access token
        $apiLoginResponse = $this->postJson('/api/login', [
            'email' => 'customer@saniatrace.test',
            'password' => 'password',
        ]);
        $apiLoginResponse->assertOk()
            ->assertJsonStructure(['message', 'user', 'access_token', 'token_type'])
            ->assertJsonPath('token_type', 'Bearer');

        // 4. API login with invalid credentials returns 401 without stack trace
        $apiInvalidResponse = $this->postJson('/api/login', [
            'email' => 'customer@saniatrace.test',
            'password' => 'incorrect-pass',
        ]);
        $apiInvalidResponse->assertStatus(401)
            ->assertJson([
                'message' => 'Invalid email or password credentials.',
            ]);
        $this->assertArrayNotHasKey('trace', $apiInvalidResponse->json());
    }

    /**
     * Unauthenticated requests to protected endpoints return proper redirects or JSON 401s.
     */
    public function test_unauthenticated_access_is_safely_rejected(): void
    {
        // Protected web routes redirect to /login
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/shipments')->assertRedirect('/login');
        $this->get('/reports')->assertRedirect('/login');
        $this->get('/global-map')->assertRedirect('/login');

        // Protected API routes return 401 JSON without stack trace leaks
        $apiUser = $this->getJson('/api/user');
        $apiUser->assertStatus(401)
            ->assertExactJson([
                'message' => 'Unauthenticated or invalid access token.',
            ]);
        $this->assertArrayNotHasKey('trace', $apiUser->json());

        $apiShipments = $this->getJson('/api/shipments');
        $apiShipments->assertStatus(401)
            ->assertExactJson([
                'message' => 'Unauthenticated or invalid access token.',
            ]);
        $this->assertArrayNotHasKey('trace', $apiShipments->json());
    }

    /**
     * Customer isolation: customer cannot view, update, or delete another customer's shipment.
     */
    public function test_strict_customer_isolation_and_scoping_on_web_and_api(): void
    {
        $customer1 = User::where('email', 'customer@saniatrace.test')->firstOrFail();
        $customer2 = User::where('email', 'customer2@saniatrace.test')->firstOrFail();

        $c1Shipment = Shipment::first();
        $c1Shipment->update(['customer_id' => $customer1->id]);

        $c2Shipment = Shipment::skip(1)->first();
        $c2Shipment->update(['customer_id' => $customer2->id]);

        // Web: Customer 1 can view their own shipment
        $this->actingAs($customer1)
            ->get("/shipments/{$c1Shipment->id}")
            ->assertOk()
            ->assertSee($c1Shipment->shipment_number);

        // Web: Customer 1 attempting to view Customer 2's shipment receives 403 Forbidden
        $this->actingAs($customer1)
            ->get("/shipments/{$c2Shipment->id}")
            ->assertForbidden();

        // Web: Customer 1 attempting to edit or delete Customer 2's shipment receives 403 Forbidden
        $this->actingAs($customer1)
            ->get("/shipments/{$c2Shipment->id}/edit")
            ->assertForbidden();

        $this->actingAs($customer1)
            ->delete("/shipments/{$c2Shipment->id}")
            ->assertForbidden();

        // API: Using Sanctum tokens
        $c1Token = $customer1->createToken('c1-test-token')->plainTextToken;

        // Customer 1 can access their own shipment via API
        $this->withHeader('Authorization', "Bearer {$c1Token}")
            ->getJson("/api/shipments/{$c1Shipment->id}")
            ->assertOk()
            ->assertJsonPath('data.shipment_number', $c1Shipment->shipment_number);

        // Customer 1 accessing Customer 2's shipment via API receives 403 Forbidden
        $c2ForbiddenView = $this->withHeader('Authorization', "Bearer {$c1Token}")
            ->getJson("/api/shipments/{$c2Shipment->id}");
        $c2ForbiddenView->assertStatus(403);

        // Customer 1 updating Customer 2's shipment via API receives 403 Forbidden
        $c2ForbiddenUpdate = $this->withHeader('Authorization', "Bearer {$c1Token}")
            ->putJson("/api/shipments/{$c2Shipment->id}", [
                'cargo_type' => 'Tampered Cargo',
            ]);
        $c2ForbiddenUpdate->assertStatus(403);

        // Customer 1 deleting Customer 2's shipment via API receives 403 Forbidden
        $c2ForbiddenDelete = $this->withHeader('Authorization', "Bearer {$c1Token}")
            ->deleteJson("/api/shipments/{$c2Shipment->id}");
        $c2ForbiddenDelete->assertStatus(403);
    }

    /**
     * Operator cannot access Admin-only web routes.
     */
    public function test_operator_is_forbidden_from_admin_only_management_routes(): void
    {
        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();
        $shipment = Shipment::firstOrFail();

        // Admin-only management routes return 403 Forbidden for operator
        $this->actingAs($operator)->get('/carriers')->assertForbidden();
        $this->actingAs($operator)->get('/locations')->assertForbidden();
        $this->actingAs($operator)->get('/users')->assertForbidden();
        $this->actingAs($operator)->get('/audit-logs')->assertForbidden();
        $this->actingAs($operator)->delete("/shipments/{$shipment->id}")->assertForbidden();
    }
}
