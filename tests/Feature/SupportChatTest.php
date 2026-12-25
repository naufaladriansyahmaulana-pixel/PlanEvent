<?php

namespace Tests\Feature;

use App\Models\SupportChat;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_participant_can_open_active_chat_and_receives_greeting_template(): void
    {
        $user = User::factory()->create([
            'role' => 'participant',
            'name' => 'Budi Santoso',
        ]);

        $response = $this->actingAs($user)->getJson(route('participant.support.chat'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'chat_id',
            'status',
            'messages',
        ]);

        $this->assertDatabaseHas('support_chats', [
            'user_id' => $user->id,
            'status' => 'open',
        ]);

        $this->assertDatabaseHas('support_messages', [
            'sender_type' => 'bot',
        ]);
    }

    public function test_participant_can_send_message_and_triggers_human_agent_acknowledgement(): void
    {
        $user = User::factory()->create(['role' => 'participant']);

        $response = $this->actingAs($user)->postJson(route('participant.support.send'), [
            'message' => 'Halo saya ingin bertanya soal verifikasi dokumen organizer.',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('support_messages', [
            'sender_id' => $user->id,
            'sender_type' => 'user',
            'message' => 'Halo saya ingin bertanya soal verifikasi dokumen organizer.',
        ]);

        // Automated bot response acknowledging human agent review
        $this->assertDatabaseHas('support_messages', [
            'sender_type' => 'bot',
        ]);
    }

    public function test_admin_cs_can_view_and_reply_to_chat(): void
    {
        $adminCs = User::factory()->create(['role' => 'admin_cs']);
        $participant = User::factory()->create(['role' => 'participant']);

        $chat = SupportChat::create([
            'user_id' => $participant->id,
            'status' => 'open',
            'last_message_at' => now(),
        ]);

        SupportMessage::create([
            'support_chat_id' => $chat->id,
            'sender_id' => $participant->id,
            'sender_type' => 'user',
            'message' => 'Mohon bantuannya untuk akun saya.',
        ]);

        $response = $this->actingAs($adminCs)->post(route('admin.cs.chats.reply', $chat->id), [
            'message' => 'Halo Kak, ada yang bisa kami bantu? Mohon informasikan emailnya.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('support_messages', [
            'support_chat_id' => $chat->id,
            'sender_id' => $adminCs->id,
            'sender_type' => 'agent',
            'message' => 'Halo Kak, ada yang bisa kami bantu? Mohon informasikan emailnya.',
        ]);

        $chat->refresh();
        $this->assertEquals('answered', $chat->status);
    }

    public function test_answered_chat_persists_for_participant_and_is_not_wiped(): void
    {
        $adminCs = User::factory()->create(['role' => 'admin_cs', 'name' => 'Agent Fadlan']);
        $participant = User::factory()->create(['role' => 'participant', 'name' => 'Zakaria']);

        $chat = SupportChat::create([
            'user_id' => $participant->id,
            'status' => 'open',
            'last_message_at' => now(),
        ]);

        SupportMessage::create([
            'support_chat_id' => $chat->id,
            'sender_id' => $participant->id,
            'sender_type' => 'user',
            'message' => 'Pertanyaan awal saya.',
        ]);

        // Admin CS answers
        $this->actingAs($adminCs)->post(route('admin.cs.chats.reply', $chat->id), [
            'message' => 'Ini balasan dari admin CS.',
        ]);

        // Participant fetches active chat: it MUST return the existing answered chat, preserving messages!
        $response = $this->actingAs($participant)->getJson(route('participant.support.chat'));

        $response->assertStatus(200);
        $response->assertJson([
            'chat_id' => $chat->id,
            'status' => 'answered',
        ]);

        $messages = $response->json('messages');
        $this->assertCount(2, $messages);
        $this->assertEquals('Ini balasan dari admin CS.', $messages[1]['message']);

        // Participant can reply back, reopening the chat status to 'open'
        $replyResponse = $this->actingAs($participant)->postJson(route('participant.support.send'), [
            'chat_id' => $chat->id,
            'message' => 'Terima kasih, saya ingin konfirmasi lagi.',
        ]);

        $replyResponse->assertStatus(200);
        $chat->refresh();
        $this->assertEquals('open', $chat->status);
    }

    public function test_participant_can_view_history_and_start_new_chat(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);

        $chat1 = SupportChat::create([
            'user_id' => $participant->id,
            'subject' => 'Tiket Konser',
            'status' => 'answered',
            'last_message_at' => now()->subDay(),
        ]);

        SupportMessage::create([
            'support_chat_id' => $chat1->id,
            'sender_id' => $participant->id,
            'sender_type' => 'user',
            'message' => 'Bagaimana tiket saya?',
        ]);

        // Get history
        $historyRes = $this->actingAs($participant)->getJson(route('participant.support.history'));
        $historyRes->assertStatus(200);
        $historyRes->assertJsonStructure(['chats']);
        $this->assertCount(1, $historyRes->json('chats'));

        // Start new chat session
        $newChatRes = $this->actingAs($participant)->postJson(route('participant.support.new'), [
            'subject' => 'Kendala Akun Baru',
        ]);

        $newChatRes->assertStatus(200);
        $newChatId = $newChatRes->json('chat_id');
        $this->assertNotEquals($chat1->id, $newChatId);

        // Previous chat should now be closed, new chat is open
        $chat1->refresh();
        $this->assertEquals('closed', $chat1->status);

        $newChat = SupportChat::find($newChatId);
        $this->assertEquals('open', $newChat->status);
    }
}
