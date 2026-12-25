<?php

namespace Tests\Feature;

use App\Models\AdminActivityLog;
use App\Models\SupportChat;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SupportTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_participant_can_create_support_ticket(): void
    {
        $user = User::factory()->create(['role' => 'participant']);

        $response = $this->actingAs($user)->post(route('participant.tickets.store'), [
            'subject' => 'Lupa kata sandi dan tidak bisa reset via email',
            'category' => 'lupa_password',
            'priority' => 'high',
            'description' => 'Email saya tidak menerima kode OTP saat reset password. Mohon bantuan tim CS.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('support_tickets', [
            'user_id' => $user->id,
            'subject' => 'Lupa kata sandi dan tidak bisa reset via email',
            'category' => 'lupa_password',
            'priority' => 'high',
            'status' => 'open',
        ]);

        $ticket = SupportTicket::where('user_id', $user->id)->first();
        $this->assertNotNull($ticket);
        $this->assertDatabaseHas('support_ticket_messages', [
            'support_ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'sender_role' => 'user',
            'message' => 'Email saya tidak menerima kode OTP saat reset password. Mohon bantuan tim CS.',
        ]);
    }

    public function test_participant_can_view_ticket_and_reply(): void
    {
        $user = User::factory()->create(['role' => 'participant']);
        $ticket = SupportTicket::create([
            'ticket_number' => SupportTicket::generateTicketNumber(),
            'user_id' => $user->id,
            'subject' => 'Kendala E-Ticket QR',
            'category' => 'tiket_qr',
            'priority' => 'medium',
            'status' => 'open',
            'description' => 'Tiket saya tidak muncul di akun.',
        ]);

        $response = $this->actingAs($user)->get(route('participant.tickets.show', $ticket->id));
        $response->assertStatus(200);
        $response->assertSee('Kendala E-Ticket QR');

        // User posts a reply
        $replyResponse = $this->actingAs($user)->post(route('participant.tickets.reply', $ticket->id), [
            'message' => 'Berikut screenshot kendala QR saya.',
        ]);

        $replyResponse->assertRedirect();
        $this->assertDatabaseHas('support_ticket_messages', [
            'support_ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'sender_role' => 'user',
            'message' => 'Berikut screenshot kendala QR saya.',
        ]);
    }

    public function test_cs_admin_can_view_tickets_and_update_status_and_assignee(): void
    {
        $admin1 = User::factory()->create(['role' => 'admin_cs']);
        $admin2 = User::factory()->create(['role' => 'admin_cs']);
        $user = User::factory()->create(['role' => 'participant']);

        $ticket = SupportTicket::create([
            'ticket_number' => SupportTicket::generateTicketNumber(),
            'user_id' => $user->id,
            'subject' => 'Permintaan Perubahan Data',
            'category' => 'kendala_akun',
            'priority' => 'low',
            'status' => 'open',
            'description' => 'Ingin update nomor telepon.',
        ]);

        $indexResponse = $this->actingAs($admin1)->get(route('admin.cs.tickets.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee($ticket->ticket_number);

        // Update status and reassign to admin2
        $updateResponse = $this->actingAs($admin1)->post(route('admin.cs.tickets.status', $ticket->id), [
            'status' => 'in_progress',
            'assigned_to_id' => $admin2->id,
            'resolution_notes' => 'Sedang dicek oleh tim CS 2',
        ]);

        $updateResponse->assertRedirect();
        $ticket->refresh();
        $this->assertEquals('in_progress', $ticket->status);
        $this->assertEquals($admin2->id, $ticket->assigned_to_id);
    }

    public function test_cs_admin_can_reply_with_public_message_and_internal_note(): void
    {
        $admin = User::factory()->create(['role' => 'admin_cs']);
        $user = User::factory()->create(['role' => 'participant']);

        $ticket = SupportTicket::create([
            'ticket_number' => SupportTicket::generateTicketNumber(),
            'user_id' => $user->id,
            'subject' => 'Pertanyaan Tiket Event',
            'category' => 'tiket_qr',
            'priority' => 'medium',
            'status' => 'open',
            'description' => 'QR code belum terbit.',
        ]);

        // Public reply
        $publicResponse = $this->actingAs($admin)->post(route('admin.cs.tickets.reply', $ticket->id), [
            'message' => 'Halo, tiket Anda sedang kami cek di sistem.',
            'is_internal_note' => 0,
        ]);
        $publicResponse->assertRedirect();

        // Internal note
        $noteResponse = $this->actingAs($admin)->post(route('admin.cs.tickets.reply', $ticket->id), [
            'message' => 'Catatan internal: user sudah diverifikasi via nomor HP.',
            'is_internal_note' => 1,
        ]);
        $noteResponse->assertRedirect();

        $this->assertDatabaseHas('support_ticket_messages', [
            'support_ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'sender_role' => 'admin',
            'message' => 'Halo, tiket Anda sedang kami cek di sistem.',
            'is_internal_note' => false,
        ]);

        $this->assertDatabaseHas('support_ticket_messages', [
            'support_ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'sender_role' => 'admin',
            'message' => 'Catatan internal: user sudah diverifikasi via nomor HP.',
            'is_internal_note' => true,
        ]);
    }

    public function test_cs_admin_can_escalate_live_chat_to_ticket(): void
    {
        $admin = User::factory()->create(['role' => 'admin_cs']);
        $user = User::factory()->create(['role' => 'participant']);

        $chat = SupportChat::create([
            'user_id' => $user->id,
            'status' => 'open',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.cs.chats.escalate', $chat->id), [
            'subject' => 'Eskalasi: Masalah Login Akun',
            'category' => 'lupa_password',
            'priority' => 'high',
            'description' => 'User melapor lupa kata sandi dan butuh reset manual oleh tim CS.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('support_tickets', [
            'user_id' => $user->id,
            'support_chat_id' => $chat->id,
            'subject' => 'Eskalasi: Masalah Login Akun',
            'priority' => 'high',
        ]);
    }

    public function test_cs_admin_can_reset_user_password_and_audit_log_is_recorded_for_superadmin(): void
    {
        $admin = User::factory()->create(['role' => 'admin_cs', 'name' => 'Agent Ani']);
        $user = User::factory()->create([
            'role' => 'participant',
            'name' => 'Budi Client',
            'email' => 'budi@test.com',
            'password' => Hash::make('oldpassword123'),
        ]);

        $ticket = SupportTicket::create([
            'ticket_number' => SupportTicket::generateTicketNumber(),
            'user_id' => $user->id,
            'subject' => 'Lupa Kata Sandi Akun',
            'category' => 'lupa_password',
            'priority' => 'high',
            'status' => 'open',
            'description' => 'Permintaan reset password.',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.cs.tickets.change-password', $ticket->id), [
            'new_password' => 'newPasswordSecure999!',
            'reason' => 'User meminta reset password darurat via tiket #'.$ticket->ticket_number,
        ]);

        $response->assertRedirect();
        $user->refresh();

        // Verify password was changed
        $this->assertTrue(Hash::check('newPasswordSecure999!', $user->password));

        // Verify audit log exists for SuperAdmin oversight
        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $admin->id,
            'action' => 'change_user_password',
            'target_type' => User::class,
            'target_id' => $user->id,
        ]);

        $log = AdminActivityLog::where('action', 'change_user_password')->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString($ticket->ticket_number, $log->description);
        $this->assertStringContainsString('User meminta reset password darurat', $log->description);
    }

    public function test_guest_can_submit_account_recovery_ticket_from_login_help(): void
    {
        $existingUser = User::factory()->create([
            'email' => 'olduser@test.com',
            'name' => 'Doni Kusuma',
            'role' => 'participant',
        ]);

        $response = $this->postJson(route('help.account-recovery'), [
            'account_email' => 'olduser@test.com',
            'contact_email' => 'doni.newcontact@gmail.com',
            'phone' => '081298765432',
            'full_name' => 'Doni Kusuma',
            'last_event_name' => 'Music Fest 2026',
            'description' => 'Email lama yahoo saya sudah dinonaktifkan oleh provider sehingga tidak bisa terima OTP. Tolong reset password.',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'ticket_number',
            'message',
        ]);

        $this->assertDatabaseHas('support_tickets', [
            'user_id' => $existingUser->id,
            'category' => 'lupa_password',
            'priority' => 'high',
            'status' => 'open',
        ]);

        $ticket = SupportTicket::where('user_id', $existingUser->id)->first();
        $this->assertNotNull($ticket);
        $this->assertStringContainsString('Doni Kusuma', $ticket->description);
        $this->assertStringContainsString('Music Fest 2026', $ticket->description);
        $this->assertStringContainsString('doni.newcontact@gmail.com', $ticket->description);

        $this->assertDatabaseHas('admin_activity_logs', [
            'action' => 'guest_account_recovery_ticket',
        ]);
    }
}
