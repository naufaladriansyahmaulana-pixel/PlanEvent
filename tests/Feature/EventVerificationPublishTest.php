<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventVerificationPublishTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_publishing_draft_event_without_documents_redirects_to_publish_request(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::create(['name' => 'Konser Musik', 'slug' => 'konser-musik', 'description' => 'Kategori musik']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Konser Musik Jazz Nusantara',
            'event_date' => now()->addDays(10),
            'start_time' => '19:00:00',
            'end_time' => '23:00:00',
            'location' => 'Istora Senayan, Jakarta',
            'price' => 150000,
            'description' => 'Konser jazz spektakuler tahunan.',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($organizer)->patch(route('organizer.events.publish', $event->id));

        $response->assertRedirect(route('organizer.events.publish-request', $event->id));
        $this->assertEquals('draft', $event->fresh()->status);
    }

    public function test_submitting_publish_request_requires_mandatory_documents_and_pic(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::create(['name' => 'Seminar Bisnis', 'slug' => 'seminar-bisnis', 'description' => 'Kategori seminar']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Seminar Bisnis Masa Depan',
            'event_date' => now()->addDays(15),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'location' => 'Jakarta Convention Center',
            'price' => 50000,
            'description' => 'Seminar strategi bisnis dan ekonomi digital.',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($organizer)->post(route('organizer.events.publish-submit', $event->id), [
            // Omitting mandatory fields to test validation
        ]);

        $response->assertSessionHasErrors([
            'pic_name',
            'pic_phone',
            'doc_surat_izin',
            'doc_surat_tempat',
            'doc_sptjm',
            'doc_proposal',
        ]);
    }

    public function test_submitting_all_letters_sets_event_status_to_pending_review(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::create(['name' => 'Workshop IT', 'slug' => 'workshop-it', 'description' => 'Kategori workshop']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Workshop AI & Laravel 2026',
            'event_date' => now()->addDays(20),
            'start_time' => '08:30:00',
            'end_time' => '16:30:00',
            'location' => 'Auditorium Kampus Utama',
            'price' => 75000,
            'description' => 'Workshop mendalam tentang AI Agent dan Laravel.',
            'status' => 'draft',
        ]);

        $suratIzin = UploadedFile::fake()->create('surat_izin_kegiatan.pdf', 300, 'application/pdf');
        $suratTempat = UploadedFile::fake()->create('izin_venue.pdf', 400, 'application/pdf');
        $sptjm = UploadedFile::fake()->create('sptjm_bermaterai.pdf', 500, 'application/pdf');
        $proposal = UploadedFile::fake()->create('proposal_rundown.pdf', 800, 'application/pdf');

        $response = $this->actingAs($organizer)->post(route('organizer.events.publish-submit', $event->id), [
            'pic_name' => 'Ahmad Faiz',
            'pic_phone' => '081234567890',
            'submission_notes' => 'Seluruh perizinan kepolisian dan pihak kampus sudah lengkap terlampir.',
            'doc_surat_izin' => $suratIzin,
            'doc_surat_tempat' => $suratTempat,
            'doc_sptjm' => $sptjm,
            'doc_proposal' => $proposal,
        ]);

        $response->assertRedirect(route('organizer.events.show', $event->id));
        $response->assertSessionHas('success');

        $fresh = $event->fresh();
        $this->assertEquals('pending_review', $fresh->status);
        $this->assertEquals('Ahmad Faiz', $fresh->pic_name);
        $this->assertEquals('081234567890', $fresh->pic_phone);
        $this->assertTrue($fresh->hasLegalDocuments());
        $this->assertCount(4, $fresh->legal_documents);

        // Verify stored files in public disk
        foreach ($fresh->legal_documents as $doc) {
            Storage::disk('public')->assertExists($doc['path']);
        }
    }

    public function test_admin_can_approve_event_publication(): void
    {
        $admin = User::factory()->create(['role' => 'admin_verifier']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::create(['name' => 'Pameran Seni', 'slug' => 'pameran-art', 'description' => 'Kategori seni']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Pameran Seni Rupa Modern',
            'event_date' => now()->addDays(30),
            'start_time' => '10:00:00',
            'end_time' => '21:00:00',
            'location' => 'Galeri Nasional',
            'price' => 25000,
            'description' => 'Pameran lukisan kontemporer.',
            'status' => 'pending_review',
            'pic_name' => 'Rina Setya',
            'pic_phone' => '08987654321',
            'legal_documents' => [
                [
                    'key' => 'surat_izin',
                    'title' => 'Surat Permohonan Izin Kegiatan',
                    'path' => 'event_letters/1/surat_izin.pdf',
                    'original_name' => 'surat_izin.pdf',
                ],
            ],
        ]);

        $response = $this->actingAs($admin)->post(route('admin.events.verification.approve', $event->id));

        $response->assertRedirect();
        $fresh = $event->fresh();
        $this->assertEquals('published', $fresh->status);
        $this->assertEquals($admin->id, $fresh->verified_by);
        $this->assertNotNull($fresh->verified_at);

        // Verify notification sent to organizer
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $organizer->id,
            'type' => 'event_approved',
        ]);
    }

    public function test_admin_can_reject_event_publication_with_dropdown_template_and_notes(): void
    {
        $admin = User::factory()->create(['role' => 'admin_verifier']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = EventCategory::create(['name' => 'Festival Kuliner', 'slug' => 'festival-kuliner', 'description' => 'Kategori kuliner']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Festival Kuliner Nusantara',
            'event_date' => now()->addDays(25),
            'start_time' => '10:00:00',
            'end_time' => '22:00:00',
            'location' => 'Lapangan Banteng',
            'price' => 0,
            'description' => 'Festival aneka masakan nusantara.',
            'status' => 'pending_review',
            'pic_name' => 'Doni Kusuma',
            'pic_phone' => '087711223344',
        ]);

        $templateReason = 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) belum bermaterai resmi 10.000';
        $optionalNotes = 'Silakan pasang materai fisik Rp 10.000 terbaru dan bubuhkan tanda tangan basah di atas materai.';

        $response = $this->actingAs($admin)->post(route('admin.events.verification.reject', $event->id), [
            'rejection_reason' => $templateReason,
            'rejection_notes' => $optionalNotes,
        ]);

        $response->assertRedirect();
        $fresh = $event->fresh();
        $this->assertEquals('rejected', $fresh->status);
        $this->assertEquals($templateReason, $fresh->rejection_reason);
        $this->assertEquals($optionalNotes, $fresh->rejection_notes);
        $this->assertEquals($admin->id, $fresh->verified_by);

        // Verify notification sent to organizer
        $notification = UserNotification::where('user_id', $organizer->id)
            ->where('type', 'event_rejected')
            ->first();

        $this->assertNotNull($notification);
        $this->assertStringContainsString($templateReason, $notification->message);
    }

    public function test_organizer_can_download_letter_templates(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);

        $response1 = $this->actingAs($organizer)->get(route('organizer.events.template', 'surat_izin'));
        $response1->assertOk();
        $response1->assertHeader('Content-Disposition', 'attachment; filename="Template_Surat_Permohonan_Izin_Event.txt"');

        $response2 = $this->actingAs($organizer)->get(route('organizer.events.template', 'sptjm'));
        $response2->assertOk();
        $response2->assertHeader('Content-Disposition', 'attachment; filename="Template_SPTJM_Keselamatan_Bermaterai.txt"');
        $this->assertStringContainsString('SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK', $response2->getContent());
    }
}
