<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventLifecycleFeedbackCertificateTest extends TestCase
{
    use RefreshDatabase;

    protected User $organizer;

    protected User $participant;

    protected EventCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create(['role' => 'organizer']);
        $this->participant = User::factory()->create(['role' => 'participant', 'name' => 'Budi Santoso']);
        $this->category = EventCategory::create([
            'name' => 'Webinar & Seminar',
            'description' => 'Event edukasi dan kampus',
        ]);
    }

    public function test_organizer_can_create_event_with_certificate_template(): void
    {
        $response = $this->actingAs($this->organizer)->post(route('organizer.events.store'), [
            'name' => 'Webinar Nasional AI Kampus',
            'category_id' => $this->category->id,
            'event_date' => now()->addDays(3)->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Zoom & Aula Kampus',
            'description' => 'Webinar teknologi kampus dengan e-sertifikat.',
            'status' => 'draft',
            'has_certificate' => '1',
            'certificate_template' => 'classic_campus',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('events', [
            'name' => 'Webinar Nasional AI Kampus',
            'has_certificate' => true,
            'certificate_template' => 'classic_campus',
        ]);
    }

    public function test_organizer_can_start_and_stop_event_and_participant_must_submit_feedback_before_certificate(): void
    {
        $event = Event::create([
            'organizer_id' => $this->organizer->id,
            'category_id' => $this->category->id,
            'name' => 'Seminar Karir Kampus',
            'event_date' => now()->addDay(),
            'start_time' => '09:00:00',
            'end_time' => '15:00:00',
            'location' => 'Auditorium Utama',
            'description' => 'Seminar kampus dengan sertifikat.',
            'status' => 'published',
            'has_certificate' => true,
            'certificate_template' => 'modern_webinar',
        ]);

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'payment_status' => 'free',
            'registered_at' => now(),
        ]);

        // 1. Organizer starts the event
        $this->actingAs($this->organizer)
            ->patch(route('organizer.events.start', $event->id))
            ->assertRedirect();

        $event->refresh();
        $this->assertEquals('ongoing', $event->status);
        $this->assertNotNull($event->started_at);

        // 2. Organizer stops / completes the event
        $this->actingAs($this->organizer)
            ->patch(route('organizer.events.complete', $event->id))
            ->assertRedirect();

        $event->refresh();
        $this->assertEquals('completed', $event->status);
        $this->assertNotNull($event->completed_at);

        // 3. Participant cannot access certificate before submitting feedback
        $this->actingAs($this->participant)
            ->get(route('participant.certificate', $registration->id))
            ->assertRedirect(route('participant.event-feedback', $registration->id));

        // 4. Participant submits feedback with rating, questions, and optional essay notes
        $this->actingAs($this->participant)
            ->post(route('participant.event-feedback.submit', $registration->id), [
                'rating' => 5,
                'event_quality' => 'Sangat Baik',
                'expectation_match' => 'Sangat Sesuai',
                'notes' => 'Materi sangat bermanfaat dan panitia ramah.',
            ])
            ->assertRedirect(route('participant.certificate', $registration->id));

        $this->assertDatabaseHas('event_feedbacks', [
            'event_id' => $event->id,
            'participant_id' => $this->participant->id,
            'rating' => 5,
            'event_quality' => 'Sangat Baik',
            'expectation_match' => 'Sangat Sesuai',
            'notes' => 'Materi sangat bermanfaat dan panitia ramah.',
        ]);

        // 5. Participant can now view & print the E-Certificate
        $this->actingAs($this->participant)
            ->get(route('participant.certificate', $registration->id))
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertSee('Seminar Karir Kampus');
    }

    public function test_non_certificate_event_only_provides_feedback_without_certificate(): void
    {
        $event = Event::create([
            'organizer_id' => $this->organizer->id,
            'category_id' => $this->category->id,
            'name' => 'Konser Musik Malam Minggu',
            'event_date' => now()->addDay(),
            'start_time' => '19:00:00',
            'end_time' => '23:00:00',
            'location' => 'Lapangan Kota',
            'description' => 'Konser hiburan tanpa sertifikat.',
            'status' => 'completed',
            'has_certificate' => false,
        ]);

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'payment_status' => 'settlement',
            'registered_at' => now(),
        ]);

        $this->actingAs($this->participant)
            ->post(route('participant.event-feedback.submit', $registration->id), [
                'rating' => 4,
                'event_quality' => 'Baik',
                'expectation_match' => 'Sesuai',
                'notes' => null,
            ])
            ->assertRedirect(route('participant.my-events'));

        $this->actingAs($this->participant)
            ->get(route('participant.certificate', $registration->id))
            ->assertRedirect(route('participant.my-events'));
    }
}
