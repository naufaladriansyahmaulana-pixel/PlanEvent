<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventTicket;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTicketsTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_create_event_with_multiple_ticket_types(): void
    {
        $organizer = User::factory()->create([
            'role' => 'organizer',
        ]);
        $category = EventCategory::factory()->create();

        $response = $this->actingAs($organizer)->post(route('organizer.events.store'), [
            'name' => 'Konser Denny Caknan 2026',
            'category_id' => $category->id,
            'event_date' => now()->addDays(10)->format('Y-m-d'),
            'start_time' => '19:00',
            'end_time' => '22:00',
            'location' => 'Stadion Mandala Krida, Yogyakarta',
            'description' => 'Konser spektakuler Denny Caknan.',
            'status' => 'draft',
            'tickets' => [
                [
                    'name' => 'Tiket Reguler / Biasa',
                    'price' => 75000,
                    'quota' => 500,
                    'description' => 'Akses tribun festival umum',
                ],
                [
                    'name' => 'Tiket Premium / VIP',
                    'price' => 200000,
                    'quota' => 100,
                    'description' => 'Tempat duduk depan panggung & free merchandise',
                ],
            ],
        ]);

        $response->assertSessionHasNoErrors();

        $event = Event::where('name', 'Konser Denny Caknan 2026')->first();
        $this->assertNotNull($event);
        $this->assertEquals(75000, $event->price);
        $this->assertEquals(600, $event->quota);

        $this->assertDatabaseHas('event_tickets', [
            'event_id' => $event->id,
            'name' => 'Tiket Reguler / Biasa',
            'price' => 75000,
            'quota' => 500,
        ]);

        $this->assertDatabaseHas('event_tickets', [
            'event_id' => $event->id,
            'name' => 'Tiket Premium / VIP',
            'price' => 200000,
            'quota' => 100,
        ]);
    }

    public function test_organizer_can_modify_ticket_price_for_price_mistake(): void
    {
        $organizer = User::factory()->create([
            'role' => 'organizer',
        ]);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'status' => 'published',
            'price' => 50000,
        ]);

        $ticket = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket Reguler',
            'price' => 50000,
            'quota' => 200,
        ]);

        // Organizer corrects price to 65000
        $response = $this->actingAs($organizer)->put(route('organizer.events.update', $event->id), [
            'name' => $event->name,
            'category_id' => $category->id,
            'event_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '18:00',
            'location' => $event->location,
            'description' => $event->description,
            'status' => 'published',
            'tickets' => [
                [
                    'id' => $ticket->id,
                    'name' => 'Tiket Reguler (Koreksi)',
                    'price' => 65000,
                    'quota' => 200,
                    'description' => 'Akses penuh',
                ],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('organizer.events.show', $event->id));

        $this->assertDatabaseHas('event_tickets', [
            'id' => $ticket->id,
            'price' => 65000,
            'name' => 'Tiket Reguler (Koreksi)',
        ]);
    }

    public function test_organizer_cannot_reduce_quota_below_sold_count(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $participant = User::factory()->create(['role' => 'participant']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $ticket = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket VIP',
            'price' => 150000,
            'quota' => 50,
        ]);

        // Create 5 confirmed registrations with distinct participants
        for ($i = 0; $i < 5; $i++) {
            $p = User::factory()->create(['role' => 'participant']);
            Registration::create([
                'event_id' => $event->id,
                'event_ticket_id' => $ticket->id,
                'ticket_name' => $ticket->name,
                'participant_id' => $p->id,
                'status' => 'confirmed',
                'order_id' => 'ORD-TEST-'.$i,
                'amount' => 150000,
            ]);
        }

        $this->assertEquals(5, $ticket->soldCount());

        // Attempt to reduce quota to 2 (less than 5 sold)
        $response = $this->actingAs($organizer)->put(route('organizer.events.update', $event->id), [
            'name' => $event->name,
            'category_id' => $category->id,
            'event_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '18:00',
            'location' => $event->location,
            'description' => $event->description,
            'status' => 'published',
            'tickets' => [
                [
                    'id' => $ticket->id,
                    'name' => $ticket->name,
                    'price' => $ticket->price,
                    'quota' => 2,
                ],
            ],
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(50, $ticket->fresh()->quota);
    }

    public function test_participant_can_register_for_specific_ticket_tier(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $participant = User::factory()->create(['role' => 'participant']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $reguler = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket Reguler',
            'price' => 50000,
            'quota' => 100,
        ]);

        $vip = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket VIP',
            'price' => 150000,
            'quota' => 20,
        ]);

        // Participant registers with VIP tier via simulate
        $response = $this->actingAs($participant)->postJson(route('participant.event-ticket.simulate', $event->id), [
            'ticket_id' => $vip->id,
            'phone' => '081234567890',
            'terms' => 'on',
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'event_ticket_id' => $vip->id,
            'ticket_name' => 'Tiket VIP',
            'participant_id' => $participant->id,
            'amount' => 150000,
            'status' => 'confirmed',
        ]);
    }
}
