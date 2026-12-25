<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Registration;
use App\Models\User;
use App\Services\EventReminderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventReminderNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected User $organizer;

    protected User $follower;

    protected User $ticketHolder;

    protected EventCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create(['role' => 'organizer', 'name' => 'Zodiak EO']);
        $this->follower = User::factory()->create(['role' => 'participant', 'name' => 'Follower Satu']);
        $this->ticketHolder = User::factory()->create(['role' => 'participant', 'name' => 'Pemegang Tiket']);

        $this->category = EventCategory::create([
            'name' => 'Seminar',
            'description' => 'Seminar',
        ]);

        // Follower follows organizer
        $this->follower->following()->attach($this->organizer->id);
    }

    public function test_organizer_gets_reminder_when_event_is_due_to_start_and_cleared_when_started(): void
    {
        $event = Event::create([
            'organizer_id' => $this->organizer->id,
            'category_id' => $this->category->id,
            'name' => 'Seminar Pagi Ini',
            'event_date' => now()->format('Y-m-d'),
            'start_time' => now()->addMinutes(20)->format('H:i:s'),
            'end_time' => now()->addHours(3)->format('H:i:s'),
            'location' => 'Aula Utama',
            'description' => 'Deskripsi event.',
            'status' => 'published',
        ]);

        // Visiting organizer dashboard triggers reminder sync and shows banner
        $this->actingAs($this->organizer)
            ->get(route('organizer.dashboard'))
            ->assertStatus(200)
            ->assertSee('Seminar Pagi Ini')
            ->assertSee('Mulai Event Sekarang');

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $this->organizer->id,
            'type' => 'event_start_reminder',
            'is_read' => false,
        ]);

        // Starting the event marks reminder as read
        $this->actingAs($this->organizer)
            ->patch(route('organizer.events.start', $event->id))
            ->assertRedirect();

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $this->organizer->id,
            'type' => 'event_start_reminder',
            'is_read' => true,
        ]);
    }

    public function test_follower_and_ticket_holder_receive_notifications_for_upcoming_and_started_events(): void
    {
        $event = Event::create([
            'organizer_id' => $this->organizer->id,
            'category_id' => $this->category->id,
            'name' => 'Tech Talk Besok',
            'event_date' => now()->format('Y-m-d'),
            'start_time' => now()->addHours(3)->format('H:i:s'),
            'end_time' => now()->addHours(6)->format('H:i:s'),
            'location' => 'Gedung Serbaguna',
            'description' => 'Tech talk seru.',
            'status' => 'published',
        ]);

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $this->ticketHolder->id,
            'status' => 'confirmed',
            'payment_status' => 'settlement',
            'registered_at' => now(),
        ]);

        // 1. Follower notification when event is published
        app(EventReminderService::class)->notifyFollowersForEvent($event, 'published');
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $this->follower->id,
            'type' => 'event_new',
            'action_url' => route('participant.event-detail', $event->id),
        ]);

        // 2. Ticket holder reminder when visiting notifications / my-events within 24h
        $this->actingAs($this->ticketHolder)
            ->get(route('participant.notifications'))
            ->assertStatus(200);

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $this->ticketHolder->id,
            'type' => 'event_ticket_reminder',
            'action_url' => route('participant.digital-ticket', $registration->id),
        ]);

        // 3. When organizer starts the event, both follower and ticket holder get notified
        $this->actingAs($this->organizer)
            ->patch(route('organizer.events.start', $event->id))
            ->assertRedirect();

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $this->follower->id,
            'type' => 'event_ongoing',
        ]);

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $this->ticketHolder->id,
            'type' => 'event_started',
        ]);
    }
}
