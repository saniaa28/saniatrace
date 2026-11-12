<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseThreeSaniaTraceBrandingAndPublicTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_application_name_is_saniatrace(): void
    {
        $this->assertSame('SaniaTrace', config('app.name'));
    }

    public function test_public_landing_page_renders_with_saniatrace_brand_and_taglines(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Track Your Cargo, Anywhere, Anytime.');
        $response->assertSee('Your Cargo Journey, Connected.');
        $response->assertSee('Track. Monitor. Deliver.');
        $response->assertSee('Live Track');
        $response->assertSee('Capabilities');
        $response->assertSee('Tracking Process');
    }

    public function test_public_live_tracking_shows_milestones_and_preserves_customer_privacy(): void
    {
        $shipment = Shipment::with('customer')->firstOrFail();

        $response = $this->get('/?tracking_number=' . $shipment->shipment_number);

        $response->assertOk();
        $response->assertSee($shipment->shipment_number);
        $response->assertSee($shipment->carrier->name);
        $response->assertSee($shipment->originLocation->name);
        $response->assertSee($shipment->destinationLocation->name);

        // Milestone event types should be visible
        foreach ($shipment->trackingEvents as $event) {
            $response->assertSee($event->event_type);
        }

        // Public visitor should NOT see customer name or email on public tracking card
        $response->assertDontSee($shipment->customer->email);
    }

    public function test_public_live_tracking_handles_non_existent_shipment(): void
    {
        $response = $this->get('/?tracking_number=NON-EXISTENT-999');

        $response->assertOk();
        $response->assertSee('Shipment Not Found');
        $response->assertSee('NON-EXISTENT-999');
    }

    public function test_login_screen_includes_saniatrace_demo_account_fillers(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Sign In to SaniaTrace');
        $response->assertSee('Demo Accounts (1-Click Fill)');
        $response->assertSee('admin@saniatrace.test');
        $response->assertSee('operator@saniatrace.test');
        $response->assertSee('customer@saniatrace.test');
    }

    public function test_saniatrace_seeded_users_can_authenticate(): void
    {
        $this->post('/login', [
            'email' => 'admin@saniatrace.test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        // Logout
        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => 'operator@saniatrace.test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        // Logout
        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => 'customer@saniatrace.test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_sidebar_navigation_enforces_role_visibility(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $customer = User::where('email', 'customer@saniatrace.test')->firstOrFail();

        // Admin sees all administration links
        $adminResponse = $this->actingAs($admin)->get('/dashboard');
        $adminResponse->assertOk();
        $adminResponse->assertSee('Dashboard');
        $adminResponse->assertSee('Shipments');
        $adminResponse->assertSee('Notifications');
        $adminResponse->assertSee('Carriers');
        $adminResponse->assertSee('Locations / Hubs');
        $adminResponse->assertSee('Audit Logs');

        // Customer sees overview & operations, but no administration links
        $customerResponse = $this->actingAs($customer)->get('/dashboard');
        $customerResponse->assertOk();
        $customerResponse->assertSee('Dashboard');
        $customerResponse->assertSee('Shipments');
        $customerResponse->assertSee('Notifications');
        $customerResponse->assertDontSee('Locations / Hubs');
        $customerResponse->assertDontSee('Audit Logs');
    }
}
