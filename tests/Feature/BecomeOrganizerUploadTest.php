<?php

namespace Tests\Feature;

use App\Models\OrganizerRequests;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BecomeOrganizerUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_multiple_verification_documents_up_to_10(): void
    {
        $user = User::factory()->create([
            'role' => 'participant',
        ]);

        $files = [];
        for ($i = 1; $i <= 5; $i++) {
            $files[] = UploadedFile::fake()->create("document_{$i}.pdf", 500, 'application/pdf');
        }

        $response = $this->actingAs($user)->post(route('participant.apply-organizer'), [
            'organization_name' => 'Komunitas Kreatif Indonesia',
            'phone' => '081234567890',
            'reason' => 'Ingin merubah Indonesia menjadi lebih baik melalui event edukasi.',
            'terms' => '1',
            'verification_documents' => $files,
        ]);

        $response->assertRedirect(route('participant.become-organizer.status'));
        $this->assertDatabaseHas('organizer_requests', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $request = OrganizerRequests::where('user_id', $user->id)->first();
        $this->assertNotNull($request);
        $this->assertStringContainsString('document_1.pdf', $request->reason);
        $this->assertStringContainsString('document_5.pdf', $request->reason);
        $this->assertIsArray($request->documents);
        $this->assertCount(5, $request->documents);
        $this->assertEquals('document_1.pdf', $request->documents[0]['name']);
    }

    public function test_user_cannot_submit_more_than_10_verification_documents(): void
    {
        $user = User::factory()->create([
            'role' => 'participant',
        ]);

        $files = [];
        for ($i = 1; $i <= 11; $i++) {
            $files[] = UploadedFile::fake()->create("doc_{$i}.pdf", 100, 'application/pdf');
        }

        $response = $this->actingAs($user)->post(route('participant.apply-organizer'), [
            'organization_name' => 'Organisasi Overlimit',
            'phone' => '081234567890',
            'reason' => 'Testing upload limit.',
            'terms' => '1',
            'verification_documents' => $files,
        ]);

        $response->assertSessionHasErrors('verification_documents');
    }
}
