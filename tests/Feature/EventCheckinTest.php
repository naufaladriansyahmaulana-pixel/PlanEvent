<?php

namespace Tests\Feature;

use App\Models\Checkin;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventPass;
use App\Models\EventTicket;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class EventCheckinTest extends TestCase
{
    use RefreshDatabase;

    public function test_participant_view_shows_valid_when_not_checked_in(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Tech Summit 2026',
        ]);

        $ticket = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket Reguler / Biasa',
            'price' => 50000,
            'quota' => 100,
        ]);

        $reg = Registration::create([
            'event_id' => $event->id,
            'event_ticket_id' => $ticket->id,
            'ticket_name' => $ticket->name,
            'participant_id' => $participant->id,
            'status' => 'confirmed',
            'order_id' => 'PE-ORDER-001',
            'amount' => 50000,
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($participant)->get(route('participant.digital-ticket', $reg->id));

        $response->assertStatus(200);
        $response->assertSee('Valid · Tiket Reguler / Biasa');
        $response->assertSee('Ready for check-in');
        $response->assertDontSee('TIKET TELAH BERHASIL DI-SCAN');
    }

    public function test_participant_view_shows_scanned_badge_and_stamp_when_checked_in(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Roblox Festival',
        ]);

        $ticket = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket Premium / VIP',
            'price' => 150000,
            'quota' => 50,
        ]);

        $reg = Registration::create([
            'event_id' => $event->id,
            'event_ticket_id' => $ticket->id,
            'ticket_name' => $ticket->name,
            'participant_id' => $participant->id,
            'status' => 'confirmed',
            'order_id' => 'PE-ORDER-002',
            'amount' => 150000,
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        $pass = EventPass::create([
            'registration_id' => $reg->id,
            'pass_code' => 'PE-261125-0099',
            'qr_token' => (string) Str::uuid(),
            'issued_at' => now(),
        ]);

        Checkin::create([
            'event_pass_id' => $pass->id,
            'checked_in_at' => now(),
            'checkin_status' => 'checked_in',
        ]);

        $response = $this->actingAs($participant)->get(route('participant.digital-ticket', $reg->id));

        $response->assertStatus(200);
        $response->assertSee('SUDAH DI-SCAN');
        $response->assertSee('TIKET TELAH BERHASIL DI-SCAN!');
        $response->assertSee('Kehadiran Terverifikasi');
        $response->assertSee('DI-SCAN');
    }

    public function test_participant_ticket_status_json_endpoint(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
        ]);

        $reg = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'ticket_name' => 'Tiket VIP',
            'status' => 'confirmed',
            'order_id' => 'PE-ORDER-003',
            'amount' => 100000,
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        $pass = EventPass::create([
            'registration_id' => $reg->id,
            'pass_code' => 'PE-261125-0100',
            'qr_token' => (string) Str::uuid(),
            'issued_at' => now(),
        ]);

        // Status before checkin
        $resBefore = $this->actingAs($participant)->getJson(route('participant.digital-ticket.status', $reg->id));
        $resBefore->assertStatus(200);
        $resBefore->assertJson(['checked_in' => false]);

        // Check in
        Checkin::create([
            'event_pass_id' => $pass->id,
            'checked_in_at' => now(),
            'checkin_status' => 'checked_in',
        ]);

        // Status after checkin
        $resAfter = $this->actingAs($participant)->getJson(route('participant.digital-ticket.status', $reg->id));
        $resAfter->assertStatus(200);
        $resAfter->assertJson(['checked_in' => true, 'ticket_name' => 'Tiket VIP']);
    }

    public function test_organizer_checkin_page_shows_ticket_stats_breakdown_and_table_column(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $participant1 = User::factory()->create(['name' => 'Peserta Satu']);
        $participant2 = User::factory()->create(['name' => 'Peserta Dua']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'PlanEvent Conference',
        ]);

        $vipTicket = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket VIP',
            'price' => 200000,
            'quota' => 50,
        ]);

        $regulerTicket = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket Reguler / Biasa',
            'price' => 50000,
            'quota' => 100,
        ]);

        $reg1 = Registration::create([
            'event_id' => $event->id,
            'event_ticket_id' => $vipTicket->id,
            'ticket_name' => $vipTicket->name,
            'participant_id' => $participant1->id,
            'status' => 'confirmed',
            'order_id' => 'PE-ORD-VIP',
            'amount' => 200000,
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        $pass1 = EventPass::create([
            'registration_id' => $reg1->id,
            'pass_code' => 'PE-261125-VIP1',
            'qr_token' => (string) Str::uuid(),
            'issued_at' => now(),
        ]);

        Checkin::create([
            'event_pass_id' => $pass1->id,
            'checked_in_at' => now(),
            'checkin_status' => 'checked_in',
        ]);

        $reg2 = Registration::create([
            'event_id' => $event->id,
            'event_ticket_id' => $regulerTicket->id,
            'ticket_name' => $regulerTicket->name,
            'participant_id' => $participant2->id,
            'status' => 'confirmed',
            'order_id' => 'PE-ORD-REG',
            'amount' => 50000,
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        EventPass::create([
            'registration_id' => $reg2->id,
            'pass_code' => 'PE-261125-REG1',
            'qr_token' => (string) Str::uuid(),
            'issued_at' => now(),
        ]);

        $response = $this->actingAs($organizer)->get(route('organizer.checkin.index', ['event_id' => $event->id]));

        $response->assertStatus(200);
        $response->assertSee('Statistik Kehadiran per Jenis Tiket');
        $response->assertSee('Log Riwayat Scan Terkini');
        $response->assertSee('Jenis Tiket');
        $response->assertSee('Tiket VIP');
        $response->assertSee('Tiket Reguler / Biasa');
        $response->assertSee('Peserta Satu');
        $response->assertSee('Peserta Dua');
    }

    public function test_organizer_can_process_checkin_and_sees_ticket_type_in_message(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $participant = User::factory()->create(['name' => 'Budi Santoso']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
        ]);

        $ticket = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket VIP',
            'price' => 100000,
            'quota' => 10,
        ]);

        $reg = Registration::create([
            'event_id' => $event->id,
            'event_ticket_id' => $ticket->id,
            'ticket_name' => $ticket->name,
            'participant_id' => $participant->id,
            'status' => 'confirmed',
            'order_id' => 'PE-ORD-BUDI',
            'amount' => 100000,
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        $pass = EventPass::create([
            'registration_id' => $reg->id,
            'pass_code' => 'PE-261125-9999',
            'qr_token' => (string) Str::uuid(),
            'issued_at' => now(),
        ]);

        $response = $this->actingAs($organizer)->post(route('organizer.checkin.process'), [
            'pass_code' => 'PE-261125-9999',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('checkins', [
            'event_pass_id' => $pass->id,
            'checkin_status' => 'checked_in',
        ]);
    }

    public function test_digital_ticket_has_google_calendar_url_and_ical_download(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Workshop UI/UX Antigravity',
            'location' => 'Jakarta Convention Center',
        ]);

        $reg = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'status' => 'confirmed',
            'order_id' => 'PE-CAL-001',
            'amount' => 50000,
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($participant)->get(route('participant.digital-ticket', $reg->id));

        $response->assertStatus(200);
        $response->assertSee('Google Calendar');
        $response->assertSee('calendar.google.com/calendar/render');
        $response->assertSee('Unduh File iCal (.ics)');
    }

    public function test_organizer_budgets_includes_automatic_ticket_sales_revenue(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $participant = User::factory()->create(['name' => 'Pembeli Tiket']);
        $category = EventCategory::factory()->create();

        $event = Event::factory()->create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Konser Musik 2026',
        ]);

        $ticket = EventTicket::create([
            'event_id' => $event->id,
            'name' => 'Tiket VIP',
            'price' => 75000,
            'quota' => 50,
        ]);

        Registration::create([
            'event_id' => $event->id,
            'event_ticket_id' => $ticket->id,
            'ticket_name' => $ticket->name,
            'participant_id' => $participant->id,
            'status' => 'confirmed',
            'order_id' => 'PE-BUDGET-001',
            'amount' => 75000,
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($organizer)->get(route('organizer.budgets.index', ['event_id' => $event->id]));

        $response->assertStatus(200);
        $response->assertSee('75.000');
        $response->assertSee('Pemasukan Penjualan Tiket');
        $response->assertSee('Log Transaksi Penjualan Tiket (Otomatis)');
        $response->assertSee('Pembeli Tiket');
    }

    public function test_admin_can_stream_event_verification_document(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::factory()->create();

        Storage::fake('public');
        Storage::disk('public')->put('event_letters/99/surat_izin_test.pdf', 'dummy pdf content');

        $event = Event::factory()->create([
            'id' => 99,
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'legal_documents' => [
                [
                    'key' => 'surat_izin',
                    'path' => 'event_letters/99/surat_izin_test.pdf',
                    'original_name' => 'surat_izin_resmi.pdf',
                    'mime' => 'application/pdf',
                ],
            ],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.events.verification.document', [
            'id' => $event->id,
            'key' => 'surat_izin',
        ]));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }
}
