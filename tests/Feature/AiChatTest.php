<?php

namespace Tests\Feature;

use App\Models\AiChatConversation;
use App\Models\AiChatMessage;
use App\Models\User;
use App\Services\AiChatService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiChatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new AiChatService)->seedDefaultFaqCache();
    }

    public function test_ai_assistant_page_requires_authentication(): void
    {
        $response = $this->get(route('participant.ai-assistant'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_participant_can_view_ai_assistant_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('participant.ai-assistant'));

        $response->assertStatus(200);
        $response->assertSee('PlanEvent AI Assistant');
        $response->assertSee('Template Pertanyaan Umum');
    }

    public function test_quick_faq_question_is_answered_from_cache_saving_tokens(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('participant.ai-assistant.send'), [
            'message' => 'Bagaimana cara membeli dan melihat e-ticket event saya?',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'from_cache' => true,
        ]);
        $response->assertJsonStructure(['answer', 'from_cache', 'hit_count', 'model', 'tokens_saved']);
    }

    public function test_identical_user_question_hits_cache_and_increments_hit_count(): void
    {
        $user = User::factory()->create();

        // 1. First time asking: Not from cache yet
        $question = 'Bagaimana alur pendaftaran peserta di PlanEvent?';
        $firstResponse = $this->actingAs($user)->postJson(route('participant.ai-assistant.send'), [
            'message' => $question,
        ]);

        $firstResponse->assertStatus(200);
        $firstResponse->assertJson([
            'success' => true,
            'from_cache' => false,
            'hit_count' => 1,
        ]);

        // 2. Second time asking: With uppercase, extra spaces, and trailing symbols -> Hits cache!
        $variation = '   BAGAIMANA ALUR PENDAFTARAN PESERTA DI PLANEVENT???   ';
        $secondResponse = $this->actingAs($user)->postJson(route('participant.ai-assistant.send'), [
            'message' => $variation,
        ]);

        $secondResponse->assertStatus(200);
        $secondResponse->assertJson([
            'success' => true,
            'from_cache' => true,
            'hit_count' => 2,
        ]);
    }

    public function test_out_of_scope_question_is_politely_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('participant.ai-assistant.send'), [
            'message' => 'Tolong berikan saya resep masakan ayam rica-rica dan cara memasak bumbu dapur',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'model' => 'PlanEvent AI',
        ]);
        $this->assertStringContainsString('khusus untuk **PlanEvent**', $response->json('answer'));
    }

    public function test_clear_chat_history_removes_messages_for_current_user(): void
    {
        $user = User::factory()->create();

        AiChatMessage::create([
            'user_id' => $user->id,
            'session_id' => 'test-session',
            'role' => 'user',
            'message' => 'Halo AI',
        ]);

        $this->assertDatabaseHas('ai_chat_messages', [
            'user_id' => $user->id,
            'message' => 'Halo AI',
        ]);

        $response = $this->actingAs($user)->postJson(route('participant.ai-assistant.clear'));

        $response->assertStatus(200);
        $this->assertDatabaseMissing('ai_chat_messages', [
            'user_id' => $user->id,
        ]);
    }

    public function test_organizer_can_view_ai_assistant_and_ask_financial_summary(): void
    {
        $organizer = User::factory()->create(['role' => 'organizer']);

        // View organizer AI assistant
        $viewResponse = $this->actingAs($organizer)->get(route('organizer.ai-assistant'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Organizer AI Financial Advisor');
        $viewResponse->assertSee('Untung Mana Rugi Mana?');

        // Ask organizer question
        $sendResponse = $this->actingAs($organizer)->postJson(route('organizer.ai-assistant.send'), [
            'message' => 'Untung mana rugi mana dari seluruh event saya?',
        ]);
        $sendResponse->assertStatus(200);
        $sendResponse->assertJson(['success' => true]);
        $this->assertNotEmpty($sendResponse->json('answer'));
    }

    public function test_notifications_page_renders_cleanly_without_attribute_leak(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('participant.notifications'));
        $response->assertStatus(200);
        $response->assertDontSee('n.unread).length; }, get filteredNotifications()');
    }

    public function test_ai_assistant_supports_conversation_history_new_chat_and_deletion(): void
    {
        $user = User::factory()->create();

        // 1. User starts chat in Thread A
        $resA = $this->actingAs($user)->postJson(route('participant.ai-assistant.send'), [
            'message' => 'Bagaimana cara membeli dan melihat e-ticket event saya?',
            'session_id' => 'conv_test_thread_a',
        ]);

        $resA->assertStatus(200);
        $resA->assertJson([
            'success' => true,
            'session_id' => 'conv_test_thread_a',
        ]);

        $this->assertDatabaseHas('ai_chat_conversations', [
            'user_id' => $user->id,
            'session_id' => 'conv_test_thread_a',
        ]);

        // 2. User requests a fresh new conversation
        $resNew = $this->actingAs($user)->postJson(route('participant.ai-assistant.new'));
        $resNew->assertStatus(200);
        $newSessionId = $resNew->json('session_id');
        $this->assertNotEmpty($newSessionId);
        $this->assertNotEquals('conv_test_thread_a', $newSessionId);

        // 3. User sends a message in Thread B
        $resB = $this->actingAs($user)->postJson(route('participant.ai-assistant.send'), [
            'message' => 'Bagaimana cara mendaftar jadi organizer?',
            'session_id' => $newSessionId,
        ]);
        $resB->assertStatus(200);

        $this->assertDatabaseHas('ai_chat_conversations', [
            'user_id' => $user->id,
            'session_id' => $newSessionId,
        ]);

        $convA = AiChatConversation::where('session_id', 'conv_test_thread_a')->first();
        $this->assertNotNull($convA);

        // 4. User loads messages from Thread A
        $loadRes = $this->actingAs($user)->getJson(route('participant.ai-assistant.load', $convA->id));
        $loadRes->assertStatus(200);
        $loadRes->assertJsonStructure([
            'success',
            'conversation' => ['id', 'session_id', 'title'],
            'messages',
        ]);

        // 5. User deletes Thread A
        $delRes = $this->actingAs($user)->deleteJson(route('participant.ai-assistant.delete', $convA->id));
        $delRes->assertStatus(200);

        $this->assertDatabaseMissing('ai_chat_conversations', [
            'id' => $convA->id,
        ]);
        $this->assertDatabaseMissing('ai_chat_messages', [
            'session_id' => 'conv_test_thread_a',
        ]);
    }
}
