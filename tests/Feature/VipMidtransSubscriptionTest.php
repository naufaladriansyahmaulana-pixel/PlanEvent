<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\User;
use App\Models\VipSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VipMidtransSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_visiting_event_detail_is_redirected_to_login_with_intended_url(): void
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
            'status' => 'published',
        ]);

        // A guest (not logged in) tries to access the event detail page
        $response = $this->get(route('participant.event-detail', $event->id));

        // Must redirect to login with info message
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('info');

        // And the intended URL in session must match the event detail URL
        $this->assertEquals(route('participant.event-detail', $event->id), session('url.intended'));
    }

    public function test_user_can_view_vip_subscription_page(): void
    {
        $user = User::factory()->create(['role' => 'participant']);

        $response = $this->actingAs($user)->get(route('vip.index'));

        $response->assertStatus(200);
        $response->assertSee('PlanEvent VIP Pass');
        $response->assertSee('49.000');
    }

    public function test_user_can_checkout_vip_and_receive_snap_token(): void
    {
        $user = User::factory()->create(['role' => 'participant']);

        $response = $this->actingAs($user)->postJson(route('vip.checkout'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'token',
            'redirect_url',
            'order_id',
        ]);

        $this->assertDatabaseHas('vip_subscriptions', [
            'user_id' => $user->id,
            'status' => 'pending',
            'amount' => 49000,
        ]);
    }

    public function test_finishing_vip_payment_activates_vip_for_one_month(): void
    {
        $user = User::factory()->create([
            'role' => 'participant',
            'email' => 'fadlanumam08@gmail.com',
            'name' => 'Fadlan Umam',
        ]);

        $orderId = 'VIP-'.$user->id.'-TEST1234';
        VipSubscription::create([
            'user_id' => $user->id,
            'order_id' => $orderId,
            'plan_name' => 'VIP Bulanan (1 Bulan)',
            'amount' => 49000,
            'period_months' => 1,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('vip.finish', ['order_id' => $orderId]));

        $response->assertOk();
        $response->assertSee('Selamat, Akun Anda Kini VIP!');
        $response->assertSee('Rp 49.000');

        $user->refresh();
        $this->assertTrue($user->isVip());
        $this->assertEquals('vip', $user->subscription_tier);
        $this->assertNotNull($user->subscription_expires_at);
        $this->assertTrue($user->subscription_expires_at->isFuture());

        // Verify notification
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'type' => 'vip_activated',
        ]);
    }

    public function test_admin_can_view_vip_management_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $vipUser = User::factory()->create([
            'role' => 'participant',
            'subscription_tier' => 'vip',
            'subscription_expires_at' => now()->addDays(30),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.vip.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Langganan VIP');
        $response->assertSee($vipUser->name);
    }

    public function test_admin_can_cancel_vip_with_reason(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $vipUser = User::factory()->create([
            'role' => 'participant',
            'subscription_tier' => 'vip',
            'subscription_expires_at' => now()->addDays(20),
        ]);

        $vipUser->vipSubscriptions()->create([
            'order_id' => 'VIP-CANCEL-TEST',
            'plan_name' => 'VIP Bulanan (1 Bulan)',
            'amount' => 49000,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $reason = 'Transaksi Midtrans tidak sah / fraud';

        $response = $this->actingAs($admin)->post(route('admin.vip.cancel', $vipUser->id), [
            'reason' => $reason,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $vipUser->refresh();
        $this->assertFalse($vipUser->isVip());
        $this->assertNull($vipUser->subscription_tier);

        // Verify cancelled in vip_subscriptions
        $this->assertDatabaseHas('vip_subscriptions', [
            'user_id' => $vipUser->id,
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_by' => $admin->id,
        ]);

        // Verify notification
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $vipUser->id,
            'type' => 'vip_cancelled',
        ]);
    }

    public function test_admin_can_grant_vip_to_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'role' => 'participant',
            'subscription_tier' => null,
            'subscription_expires_at' => null,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.vip.grant', $user->id), [
            'months' => 2,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue($user->isVip());
        $this->assertEquals('vip', $user->subscription_tier);
        $this->assertTrue($user->subscription_expires_at->gt(now()->addDays(50)));
    }

    public function test_register_page_has_clickable_help_button_and_correct_footer(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('auth-need-help-btn');
        $response->assertSee('Zodiak Grup');
        $response->assertSee('All rights reserved');
    }
}
