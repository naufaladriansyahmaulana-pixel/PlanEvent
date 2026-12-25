<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventPass;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ParticipantEventsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_visiting_my_events(): void
    {
        $response = $this->get(route('participant.my-events'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_my_events_page(): void
    {
        $user = User::factory()->create([
            'role' => 'participant',
        ]);

        $response = $this->actingAs($user)->get(route('participant.my-events'));

        $response->assertStatus(200);
        $response->assertSee('Your plans, all in one place');
    }

    public function test_authenticated_user_can_view_digital_ticket(): void
    {
        $user = User::factory()->create([
            'role' => 'participant',
        ]);

        $organizer = User::factory()->create([
            'role' => 'organizer',
        ]);

        $category = EventCategory::factory()->create(['name' => 'Design & Technology']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Design Forward Summit Test',
            'event_date' => now()->addDays(10)->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'location' => 'Resinda Grand Ballroom, Karawang Barat',
            'description' => 'A premier design gathering.',
            'price' => 49.00,
            'status' => 'published',
        ]);

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $user->id,
            'status' => 'confirmed',
            'registered_at' => now(),
        ]);

        EventPass::create([
            'registration_id' => $registration->id,
            'pass_code' => 'PE-261114-0842',
            'qr_token' => (string) Str::uuid(),
            'issued_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('participant.digital-ticket', $registration->id));

        $response->assertStatus(200);
        $response->assertSee('Your digital ticket');
        $response->assertSee('Design Forward Summit Test');
        $response->assertSee('PE-261114-0842');
        $response->assertSee('Ready for check-in');
    }

    public function test_authenticated_user_can_view_registration_confirmation(): void
    {
        $user = User::factory()->create([
            'role' => 'participant',
        ]);

        $organizer = User::factory()->create([
            'role' => 'organizer',
        ]);

        $category = EventCategory::factory()->create(['name' => 'Design & Technology']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Design Forward Summit Test 2',
            'event_date' => now()->addDays(15)->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'location' => 'Resinda Grand Ballroom, Karawang Barat',
            'description' => 'A premier design conference.',
            'price' => 49.00,
            'status' => 'published',
        ]);

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $user->id,
            'status' => 'confirmed',
            'registered_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('participant.registration-confirmation', $registration->id));

        $response->assertStatus(200);
        $response->assertSeeText("You're going to Design Forward Summit Test 2!");
        $response->assertSee('Registration confirmed');
        $response->assertSee('View digital ticket');
    }

    public function test_authenticated_user_can_download_event_calendar(): void
    {
        $user = User::factory()->create([
            'role' => 'participant',
        ]);

        $organizer = User::factory()->create([
            'role' => 'organizer',
        ]);

        $category = EventCategory::factory()->create(['name' => 'Design & Technology']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Design Forward Summit Calendar Test',
            'event_date' => now()->addDays(20)->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'location' => 'Resinda Grand Ballroom, Karawang Barat',
            'description' => 'Calendar test description',
            'price' => 49.00,
            'status' => 'published',
        ]);

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $user->id,
            'status' => 'confirmed',
            'registered_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('participant.event-calendar', $registration->id));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
        $this->assertStringContainsString('BEGIN:VCALENDAR', $response->getContent());
        $this->assertStringContainsString('SUMMARY:Design Forward Summit Calendar Test', $response->getContent());
    }
}
