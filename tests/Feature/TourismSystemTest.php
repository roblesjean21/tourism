<?php

namespace Tests\Feature;

use App\Destination;
use App\Reservation;
use App\TimeSlot;
use App\TourismReport;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TourismSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\DatabaseSeeder::class);
    }

    public function test_public_pages_render_cleanly()
    {
        $dest = Destination::firstOrFail();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Explore Sustainably')
            ->assertDontSee('Live Eco-Loop Flow &amp; LGU Capacity Governance', false);

        $this->get('/destinations')->assertStatus(200)->assertSee('Emerald Lagoon Eco-Park');
        $this->get('/destinations/' . $dest->destination_id)
            ->assertStatus(200)
            ->assertSee('Sign in to Make a Reservation');
        $this->get('/safety')->assertStatus(200)->assertSee('Live Crowd Capacity');
        $this->get('/login')->assertStatus(200)->assertSee('Welcome Back')->assertDontSee('SYSTEM ARCHITECTURE MODULES');
        $this->get('/register')->assertStatus(200)->assertSee('Create Your EcoLoop Account');
    }

    public function test_tourist_flowchart_booking_and_cancellation()
    {
        $tourist = User::where('email', 'tourist@tourism.test')->firstOrFail();
        $this->actingAs($tourist);

        // Role protection: tourist cannot access LGU dashboard
        $this->get('/lgu/dashboard')->assertRedirect('/tourist/bookings');

        $slot = TimeSlot::where('available_slots', '>=', 2)->firstOrFail();

        // Public routes redirect cleanly into the signed-in workspace shell
        $this->get('/destinations/' . $slot->destination_id)
            ->assertRedirect('/app/destinations/' . $slot->destination_id);
        $this->get('/safety')->assertRedirect('/app/safety');

        // Signed-in workspace views keep consistent sidebar layout and omit Public Home Page button
        $this->get('/app/destinations')
            ->assertStatus(200)
            ->assertSee('Browse Eco-Destinations')
            ->assertDontSee('Public Home Page');
        $this->get('/app/destinations/' . $slot->destination_id)
            ->assertStatus(200)
            ->assertSee('Select Available Time Window')
            ->assertDontSee('Public Home Page');
        $this->get('/app/safety')
            ->assertStatus(200)
            ->assertSee('Real-Time Eco-Loop Occupancy')
            ->assertDontSee('Public Home Page');

        $initialAvailable = $slot->available_slots;

        $response = $this->post('/reservations', [
            'destination_id' => $slot->destination_id,
            'slot_id' => $slot->slot_id,
            'visitor_count' => 2,
        ]);

        $response->assertRedirect('/tourist/bookings');
        $slot->refresh();
        $this->assertEquals($initialAvailable - 2, $slot->available_slots);

        $latest = Reservation::orderByDesc('reservation_id')->firstOrFail();
        $this->get('/tourist/bookings')
            ->assertStatus(200)
            ->assertSee($latest->booking_reference)
            ->assertDontSee('Public Home Page');

        $this->post('/reservations/' . $latest->reservation_id . '/cancel')
            ->assertRedirect();

        $slot->refresh();
        $latest->refresh();
        $this->assertEquals($initialAvailable, $slot->available_slots);
        $this->assertEquals('cancelled', $latest->reservation_status);
    }

    public function test_all_staff_module_dashboards_render_and_enforce_roles()
    {
        $report = TourismReport::firstOrFail();

        $lgu = User::where('email', 'lgu@tourism.test')->firstOrFail();
        $this->actingAs($lgu);
        $this->get('/lgu/dashboard')
            ->assertStatus(200)
            ->assertSee('Tourism Office / LGU Executive Overview')
            ->assertDontSee('My Bookings')
            ->assertDontSee('My Profile');
        $this->get('/lgu/users')->assertStatus(200)->assertSee('Elena Santos');
        $this->get('/lgu/vendors')->assertStatus(200)->assertSee('Reef Safe Snorkel Rentals');
        $this->get('/lgu/reports')->assertStatus(200)->assertSee('Weekly Municipal Tourist Flow');
        $this->get('/lgu/reports/' . $report->report_id . '/csv')->assertStatus(200);

        $manager = User::where('email', 'manager@tourism.test')->firstOrFail();
        $this->actingAs($manager);
        $this->get('/manager/dashboard')
            ->assertStatus(200)
            ->assertSee('Destination Manager Operations')
            ->assertDontSee('My Bookings')
            ->assertDontSee('My Profile');
        $this->get('/manager/destinations')->assertStatus(200)->assertSee('Add New Destination');
        $this->get('/manager/reservations')->assertStatus(200)->assertSee('ECO-2026-1001');
        $this->get('/manager/arrivals')->assertStatus(200)->assertSee('Log Visitor Arrival');

        $vendor = User::where('email', 'vendor@tourism.test')->firstOrFail();
        $this->actingAs($vendor);
        $this->get('/vendor/dashboard')
            ->assertStatus(200)
            ->assertSee('Lagoon Bamboo &amp; Kayak Outfitters', false)
            ->assertDontSee('My Bookings')
            ->assertDontSee('My Profile');
        $this->get('/app/safety')
            ->assertStatus(200)
            ->assertSee('Real-Time Eco-Loop Occupancy')
            ->assertDontSee('My Bookings');
        $this->get('/tourist/bookings')->assertRedirect('/vendor/dashboard');

        $safety = User::where('email', 'safety@tourism.test')->firstOrFail();
        $this->actingAs($safety);
        $this->get('/safety/dashboard')
            ->assertStatus(200)
            ->assertSee('Live Site Crowd Density Monitor')
            ->assertDontSee('My Bookings');
    }
}
