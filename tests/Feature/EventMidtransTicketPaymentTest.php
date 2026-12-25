<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventMidtransTicketPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected EventCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'participant',
            'phone' => '081234567890',
        ]);

        $this->category = EventCategory::create([
            'name' => 'Konser Musik',
            'description' => 'Kategori untuk konser musik dan hiburan panggung.',
        ]);
    }

    public function test_guest_is_redirected_to_login_when_registering_for_event(): void
    {
        $event = Event::create([
            'organizer_id' => $this->user->id,
            'category_id' => $this->category->id,
            'name' => 'Sport Center Karawang Fest',
            'slug' => 'sport-center-karawang-fest',
            'description' => 'Event deskripsi',
            'event_date' => now()->addDays(10),
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'location' => 'GOR Panatayuda',
            'price' => 150000,
            'capacity' => 200,
            'status' => 'published',
        ]);

        $response = $this->get(route('participant.event-register', $event->id));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_event_register_form_with_rupiah(): void
    {
        $event = Event::create([
            'organizer_id' => $this->user->id,
            'category_id' => $this->category->id,
            'name' => 'Sport Center Karawang Fest',
            'slug' => 'sport-center-karawang-fest-2',
            'description' => 'Event deskripsi',
            'event_date' => now()->addDays(10),
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'location' => 'GOR Panatayuda',
            'price' => 150000,
            'capacity' => 200,
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->user)->get(route('participant.event-register', $event->id));
        $response->assertStatus(200);
        $response->assertSee('Rp 150.000');
        $response->assertSee('Midtrans Payment Gateway');
        $response->assertDontSee('$150,000.00');
    }

    public function test_free_event_registration_is_completed_directly(): void
    {
        $freeEvent = Event::create([
            'organizer_id' => $this->user->id,
            'category_id' => $this->category->id,
            'name' => 'Workshop Gratis',
            'slug' => 'workshop-gratis',
            'description' => 'Event gratis',
            'event_date' => now()->addDays(5),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'location' => 'Aula Pemda',
            'price' => 0,
            'capacity' => 100,
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->user)->postJson(route('participant.event-register.post', $freeEvent->id), [
            'terms' => 'on',
            'phone' => '081234567890',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'is_free' => true,
        ]);

        $this->assertDatabaseHas('registrations', [
            'event_id' => $freeEvent->id,
            'participant_id' => $this->user->id,
            'status' => 'confirmed',
            'payment_status' => 'free',
        ]);
    }

    public function test_paid_event_registration_creates_midtrans_session(): void
    {
        $paidEvent = Event::create([
            'organizer_id' => $this->user->id,
            'category_id' => $this->category->id,
            'name' => 'Konser Musik Megah',
            'slug' => 'konser-musik-megah',
            'description' => 'Event berbayar',
            'event_date' => now()->addDays(20),
            'start_time' => '18:00:00',
            'end_time' => '22:00:00',
            'location' => 'Stadion Singaperbangsa',
            'price' => 150000,
            'capacity' => 500,
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->user)->postJson(route('participant.event-register.post', $paidEvent->id), [
            'terms' => 'on',
            'phone' => '081234567890',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'is_free' => false,
        ]);

        $data = $response->json();
        $this->assertNotEmpty($data['order_id']);
        $this->assertStringStartsWith('TIKET-EVT', $data['order_id']);

        $this->assertDatabaseHas('registrations', [
            'event_id' => $paidEvent->id,
            'participant_id' => $this->user->id,
            'order_id' => $data['order_id'],
            'amount' => 150000,
            'payment_status' => 'pending',
        ]);
    }

    public function test_finish_ticket_payment_callback_activates_ticket_and_pass(): void
    {
        $event = Event::create([
            'organizer_id' => $this->user->id,
            'category_id' => $this->category->id,
            'name' => 'Seminar Teknologi',
            'slug' => 'seminar-teknologi',
            'description' => 'Event deskripsi',
            'event_date' => now()->addDays(7),
            'start_time' => '09:00:00',
            'end_time' => '15:00:00',
            'location' => 'Hotel Resinda',
            'price' => 75000,
            'capacity' => 150,
            'status' => 'published',
        ]);

        $orderId = 'TIKET-EVT'.$event->id.'-U'.$this->user->id.'-202610300001';

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $this->user->id,
            'order_id' => $orderId,
            'amount' => 75000,
            'status' => 'pending',
            'payment_status' => 'pending',
            'registered_at' => now(),
        ]);

        $response = $this->actingAs($this->user)->get(route('participant.event-ticket.finish', ['order_id' => $orderId]));

        $response->assertRedirect(route('participant.registration-confirmation', $registration->id));

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'confirmed',
            'payment_status' => 'settlement',
        ]);

        $this->assertDatabaseHas('event_passes', [
            'registration_id' => $registration->id,
        ]);
    }
}
