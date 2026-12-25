<?php

namespace Tests\Feature;

use App\Models\BudgetCategory;
use App\Models\BudgetRecord;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventFeedback;
use App\Models\Registration;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizerReportsBroadcastFeedbackTest extends TestCase
{
    use RefreshDatabase;

    protected User $organizer;

    protected User $otherOrganizer;

    protected User $participant;

    protected EventCategory $category;

    protected Event $event;

    protected Event $otherEvent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create(['role' => 'organizer', 'name' => 'Panitia Utama']);
        $this->otherOrganizer = User::factory()->create(['role' => 'organizer', 'name' => 'Panitia Lain']);
        $this->participant = User::factory()->create(['role' => 'participant', 'name' => 'Siti Aminah']);

        $this->category = EventCategory::create([
            'name' => 'Teknologi',
            'description' => 'Event teknologi dan seminar',
        ]);

        $this->event = Event::create([
            'organizer_id' => $this->organizer->id,
            'category_id' => $this->category->id,
            'name' => 'Laravel Conf Jakarta',
            'event_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '17:00',
            'location' => 'Jakarta Convention Center',
            'price' => 150000,
            'description' => 'Konferensi Laravel tahunan.',
            'status' => 'published',
        ]);

        $this->otherEvent = Event::create([
            'organizer_id' => $this->otherOrganizer->id,
            'category_id' => $this->category->id,
            'name' => 'Konser Musik Rahasia',
            'event_date' => now()->addDays(10)->format('Y-m-d'),
            'start_time' => '19:00',
            'end_time' => '22:00',
            'location' => 'Bandung',
            'price' => 200000,
            'description' => 'Konser milik organizer lain.',
            'status' => 'published',
        ]);
    }

    public function test_organizer_can_export_participants_csv_scoped_to_own_events(): void
    {
        $formulaParticipant = User::factory()->create([
            'role' => 'participant',
            'name' => '=SUM(1,2)',
            'email' => 'formula@example.com',
        ]);

        $otherParticipant = User::factory()->create([
            'role' => 'participant',
            'name' => 'Peserta Organizer Lain',
            'email' => 'other@example.com',
        ]);

        Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'amount' => 150000,
            'ticket_name' => 'VIP Pass',
        ]);

        Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $formulaParticipant->id,
            'status' => 'pending',
            'amount' => 150000,
            'ticket_name' => 'Reguler',
        ]);

        Registration::create([
            'event_id' => $this->otherEvent->id,
            'participant_id' => $otherParticipant->id,
            'status' => 'confirmed',
            'amount' => 200000,
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.participants.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('Siti Aminah', $content);
        $this->assertStringContainsString("'=SUM(1,2)", $content);
        $this->assertStringNotContainsString('Peserta Organizer Lain', $content);
    }

    public function test_organizer_can_export_budgets_csv_with_ticket_and_manual_records(): void
    {
        $budgetCategory = BudgetCategory::create([
            'name' => 'Venue & Sewa',
            'description' => 'Biaya venue dan perlengkapan',
        ]);

        Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'payment_status' => 'settlement',
            'amount' => 150000,
            'ticket_name' => 'VIP Pass',
            'order_id' => 'ORD-TEST-001',
            'paid_at' => now(),
        ]);

        BudgetRecord::create([
            'event_id' => $this->event->id,
            'category_id' => $budgetCategory->id,
            'type' => 'expense',
            'transaction_name' => 'Sewa Proyektor',
            'amount' => 50000,
            'transaction_date' => now()->format('Y-m-d'),
            'description' => 'Invoice #001',
        ]);

        BudgetRecord::create([
            'event_id' => $this->otherEvent->id,
            'category_id' => $budgetCategory->id,
            'type' => 'expense',
            'transaction_name' => 'Biaya Rahasia Lain',
            'amount' => 999999,
            'transaction_date' => now()->format('Y-m-d'),
            'description' => 'Tidak boleh muncul',
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.budgets.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringContainsString('ORD-TEST-001', $content);
        $this->assertStringContainsString('Sewa Proyektor', $content);
        $this->assertStringContainsString('RINGKASAN KEUANGAN', $content);
        $this->assertStringNotContainsString('Biaya Rahasia Lain', $content);
    }

    public function test_organizer_can_broadcast_announcement_to_confirmed_participants(): void
    {
        $pendingParticipant = User::factory()->create(['role' => 'participant']);
        $rejectedParticipant = User::factory()->create(['role' => 'participant']);

        Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'amount' => 150000,
        ]);

        Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $pendingParticipant->id,
            'status' => 'pending',
            'amount' => 150000,
        ]);

        Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $rejectedParticipant->id,
            'status' => 'rejected',
            'amount' => 150000,
        ]);

        $response = $this->actingAs($this->organizer)
            ->post(route('organizer.participants.broadcast'), [
                'event_id' => $this->event->id,
                'target_status' => 'confirmed',
                'title' => 'Pintu Registrasi Dibuka Jam 08:00',
                'message' => 'Harap membawa QR Code tiket digital Anda.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $this->participant->id,
            'type' => 'organizer_broadcast',
            'title' => '[Laravel Conf Jakarta] Pintu Registrasi Dibuka Jam 08:00',
            'message' => 'Harap membawa QR Code tiket digital Anda.',
        ]);

        $this->assertSame(0, UserNotification::where('user_id', $pendingParticipant->id)->count());
        $this->assertSame(0, UserNotification::where('user_id', $rejectedParticipant->id)->count());
    }

    public function test_organizer_cannot_broadcast_to_another_organizers_event(): void
    {
        $response = $this->actingAs($this->organizer)
            ->post(route('organizer.participants.broadcast'), [
                'event_id' => $this->otherEvent->id,
                'target_status' => 'confirmed',
                'title' => 'Tes Ilegal',
                'message' => 'Tidak boleh terkirim.',
            ]);

        $response->assertSessionHasErrors('event_id');
        $this->assertSame(0, UserNotification::count());
    }

    public function test_organizer_can_view_feedback_analytics_recap_scoped_to_own_events(): void
    {
        $regOwn = Registration::create([
            'event_id' => $this->event->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'amount' => 150000,
        ]);

        $regOther = Registration::create([
            'event_id' => $this->otherEvent->id,
            'participant_id' => $this->participant->id,
            'status' => 'confirmed',
            'amount' => 200000,
        ]);

        EventFeedback::create([
            'event_id' => $this->event->id,
            'registration_id' => $regOwn->id,
            'participant_id' => $this->participant->id,
            'rating' => 5,
            'event_quality' => 'Sangat Baik',
            'expectation_match' => 'Sesuai Ekspektasi',
            'notes' => 'Acara sangat rapi dan bermanfaat!',
        ]);

        EventFeedback::create([
            'event_id' => $this->otherEvent->id,
            'registration_id' => $regOther->id,
            'participant_id' => $this->participant->id,
            'rating' => 1,
            'event_quality' => 'Kurang',
            'expectation_match' => 'Tidak Sesuai',
            'notes' => 'Komentar event organizer lain',
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.feedbacks.index'));

        $response->assertOk();
        $response->assertSee('5.0');
        $response->assertSee('Acara sangat rapi dan bermanfaat!');
        $response->assertDontSee('Komentar event organizer lain');
    }

    public function test_non_organizer_cannot_access_organizer_export_broadcast_or_feedback_routes(): void
    {
        $this->actingAs($this->participant)
            ->get(route('organizer.participants.export'))
            ->assertRedirect();

        $this->actingAs($this->participant)
            ->get(route('organizer.budgets.export'))
            ->assertRedirect();

        $this->actingAs($this->participant)
            ->get(route('organizer.feedbacks.index'))
            ->assertRedirect();

        $this->actingAs($this->participant)
            ->post(route('organizer.participants.broadcast'), [
                'event_id' => $this->event->id,
                'title' => 'Akses Ditolak',
                'message' => 'Harus ditolak.',
            ])
            ->assertRedirect();
    }
}
