<?php

namespace Tests\Feature;

use App\Models\Checkin;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventPass;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class EventStaffScannerGateTest extends TestCase
{
    use RefreshDatabase;

    protected User $organizer;

    protected User $participant;

    protected EventCategory $category;

    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create([
            'role' => 'organizer',
        ]);

        $this->participant = User::factory()->create([
            'role' => 'participant',
            'name' => 'Fadlan Umam',
            'phone' => '081234567890',
        ]);

        $this->category = EventCategory::create([
            'name' => 'Festival Musik',
            'description' => 'Event festival musik',
        ]);

        $this->event = Event::create([
            'organizer_id' => $this->organizer->id,
            'category_id' => $this->category->id,
            'name' => 'Sport Center Karawang Fest',
            'slug' => 'sport-center-karawang-fest-test',
            'description' => 'Event deskripsi',
            'event_date' => now()->addDays(5),
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'location' => 'GOR Panatayuda',
            'price' => 150000,
            'capacity' => 200,
            'status' => 'published',
        ]);
    }

    public function test_organizer_can_fetch_scanner_link_and_token(): void
    {
        $response = $this->actingAs($this->organizer)->getJson(route('organizer.events.scanner-info', $this->event->id));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'event_name' => $this->event->name,
        ]);

        $data = $response->json();
        $this->assertNotEmpty($data['scanner_url']);
        $this->assertNotEmpty($data['scanner_passcode']);
    }

    public function test_staff_can_access_gate_scanner_without_login_via_token(): void
    {
        $token = $this->event->getOrCreateScannerToken();

        $response = $this->get(route('scanner.gate', ['token' => $token]));
        $response->assertStatus(200);
        $response->assertSee('STAFF GATE SCANNER');
        $response->assertSee('Sport Center Karawang Fest');
    }

    public function test_staff_can_scan_valid_ticket_qr_code(): void
    {
        $token = $this->event->getOrCreateScannerToken();

        $registration = Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'payment_status' => 'settlement',
            'registered_at' => now(),
        ]);

        $qrToken = (string) Str::uuid();
        $pass = EventPass::create([
            'registration_id' => $registration->id,
            'pass_code' => 'PE-261101-0001',
            'qr_token' => $qrToken,
            'issued_at' => now(),
        ]);

        $response = $this->postJson(route('scanner.gate.unlock', ['token' => $token]), [
            'passcode' => $this->event->scanner_passcode,
        ]);
        $response->assertStatus(200)->assertJson(['success' => true]);

        $response = $this->postJson(route('scanner.gate.process', ['token' => $token]), [
            'code' => $qrToken,
            'staff_name' => 'Pintu Barat',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'title' => 'Check-in Berhasil! ✅',
            'attendee' => [
                'name' => 'Fadlan Umam',
                'pass_code' => 'PE-261101-0001',
            ],
        ]);

        $this->assertDatabaseHas('checkins', [
            'event_pass_id' => $pass->id,
            'checkin_status' => 'checked_in',
        ]);
    }

    public function test_scanning_same_ticket_twice_returns_already_used_warning(): void
    {
        $token = $this->event->getOrCreateScannerToken();

        $registration = Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'payment_status' => 'settlement',
            'registered_at' => now(),
        ]);

        $pass = EventPass::create([
            'registration_id' => $registration->id,
            'pass_code' => 'PE-261101-0002',
            'qr_token' => (string) Str::uuid(),
            'issued_at' => now(),
        ]);

        // First check-in
        Checkin::create([
            'event_pass_id' => $pass->id,
            'checked_in_at' => now()->subMinutes(10),
            'checkin_status' => 'checked_in',
        ]);

        $this->postJson(route('scanner.gate.unlock', ['token' => $token]), [
            'passcode' => $this->event->scanner_passcode,
        ])->assertStatus(200);

        // Attempt second check-in
        $response = $this->postJson(route('scanner.gate.process', ['token' => $token]), [
            'code' => $pass->pass_code,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'already_used',
            'title' => 'Tiket Sudah Dipakai! ❌',
        ]);
    }

    public function test_staff_can_scan_pending_ticket_and_auto_confirms_at_gate(): void
    {
        $token = $this->event->getOrCreateScannerToken();

        $registration = Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $this->participant->id,
            'status' => 'pending',
            'payment_status' => 'pending',
            'registered_at' => now(),
        ]);

        $pass = EventPass::create([
            'registration_id' => $registration->id,
            'pass_code' => 'PE-261101-0003',
            'qr_token' => (string) Str::uuid(),
            'issued_at' => now(),
        ]);

        $this->postJson(route('scanner.gate.unlock', ['token' => $token]), [
            'passcode' => $this->event->scanner_passcode,
        ])->assertStatus(200);

        $response = $this->postJson(route('scanner.gate.process', ['token' => $token]), [
            'code' => $pass->qr_token,
            'staff_name' => 'Pintu Masuk',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'title' => 'Check-in Berhasil! ✅',
        ]);

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'confirmed',
        ]);

        $this->assertDatabaseHas('checkins', [
            'event_pass_id' => $pass->id,
            'checkin_status' => 'checked_in',
        ]);
    }

    public function test_organizer_can_set_custom_key_code_and_outsider_is_blocked_without_it(): void
    {
        $token = $this->event->getOrCreateScannerToken();

        // Reject invalid passcode (less than 5 chars)
        $this->actingAs($this->organizer)
            ->postJson(route('organizer.events.scanner-passcode', $this->event->id), [
                'passcode' => 'ABC',
            ])
            ->assertStatus(422);

        // Set custom alphanumeric 5-char key code
        $this->actingAs($this->organizer)
            ->postJson(route('organizer.events.scanner-passcode', $this->event->id), [
                'passcode' => 'gate5',
            ])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'scanner_passcode' => 'GATE5',
            ]);

        $this->assertDatabaseHas('events', [
            'id' => $this->event->id,
            'scanner_passcode' => 'GATE5',
        ]);

        // Simulate outsider (logged out) trying to scan without unlocking
        auth()->logout();
        $this->postJson(route('scanner.gate.process', ['token' => $token]), [
            'code' => 'PE-ANY-CODE',
        ])->assertStatus(403)
            ->assertJson(['status' => 'unauthorized']);

        // Wrong key code is rejected
        $this->postJson(route('scanner.gate.unlock', ['token' => $token]), [
            'passcode' => 'WRONG1',
        ])->assertStatus(422)
            ->assertJson(['success' => false]);

        // Correct key code (case-insensitive) unlocks access
        $this->postJson(route('scanner.gate.unlock', ['token' => $token]), [
            'passcode' => 'gate5',
        ])->assertStatus(200)
            ->assertJson(['success' => true]);
    }
}
