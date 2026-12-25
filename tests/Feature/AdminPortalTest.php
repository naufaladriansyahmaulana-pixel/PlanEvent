<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\OrganizerRequests;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_renders_successfully(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertSee('Portal Administrasi');
        $response->assertSee('Internal Staff Portal');
    }

    public function test_participant_cannot_login_through_admin_portal(): void
    {
        $participant = User::factory()->create([
            'role' => 'participant',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => $participant->email,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_superadmin_can_login_and_activity_is_logged(): void
    {
        $superadmin = User::factory()->create([
            'role' => 'superadmin',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => $superadmin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($superadmin);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $superadmin->id,
            'action' => 'login',
        ]);
    }

    public function test_superadmin_can_login_with_username_and_remember_me(): void
    {
        $superadmin = User::factory()->create([
            'name' => 'zodiak6',
            'email' => 'zodiak6@gmail.com',
            'role' => 'superadmin',
            'password' => bcrypt('fadlanganteng123'),
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'zodiak6',
            'password' => 'fadlanganteng123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($superadmin);
    }

    public function test_superadmin_can_create_new_admin_and_log_is_recorded(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $response = $this->actingAs($superadmin)->post(route('admin.staff.store'), [
            'name' => 'Budi CS Support',
            'email' => 'budics@planevent.com',
            'password' => 'secret12345',
            'role' => 'admin_cs',
        ]);

        $response->assertRedirect(route('admin.staff.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'budics@planevent.com',
            'role' => 'admin_cs',
        ]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $superadmin->id,
            'action' => 'create_admin',
        ]);
    }

    public function test_superadmin_can_update_admin_role(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $adminCs = User::factory()->create(['role' => 'admin_cs']);

        $response = $this->actingAs($superadmin)->put(route('admin.staff.update', $adminCs->id), [
            'name' => $adminCs->name,
            'email' => $adminCs->email,
            'role' => 'admin_verifier',
        ]);

        $response->assertRedirect(route('admin.staff.index'));
        $this->assertDatabaseHas('users', [
            'id' => $adminCs->id,
            'role' => 'admin_verifier',
        ]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $superadmin->id,
            'action' => 'update_admin',
        ]);
    }

    public function test_superadmin_can_delete_admin(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $adminToDelete = User::factory()->create(['role' => 'admin_cs']);

        $response = $this->actingAs($superadmin)->delete(route('admin.staff.destroy', $adminToDelete->id));

        $response->assertRedirect(route('admin.staff.index'));
        $this->assertDatabaseMissing('users', ['id' => $adminToDelete->id]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $superadmin->id,
            'action' => 'delete_admin',
        ]);
    }

    public function test_subadmin_cannot_access_staff_management(): void
    {
        $adminCs = User::factory()->create(['role' => 'admin_cs']);

        $response = $this->actingAs($adminCs)->get(route('admin.staff.index'));

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_verifier_can_approve_organizer_request_and_upgrades_role(): void
    {
        $verifier = User::factory()->create(['role' => 'admin_verifier']);
        $participant = User::factory()->create(['role' => 'participant']);

        $request = OrganizerRequests::create([
            'user_id' => $participant->id,
            'reason' => 'Ingin menyelenggarakan workshop teknologi',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($verifier)->post(route('admin.organizers.approve', $request->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('organizer_requests', [
            'id' => $request->id,
            'status' => 'approved',
            'reviewed_by' => $verifier->id,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $participant->id,
            'role' => 'organizer',
        ]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $verifier->id,
            'action' => 'approve_organizer',
        ]);
    }

    public function test_verifier_can_reject_organizer_request_with_reason_and_optional_notes(): void
    {
        $verifier = User::factory()->create(['role' => 'admin_verifier']);
        $participant = User::factory()->create(['role' => 'participant']);

        $request = OrganizerRequests::create([
            'user_id' => $participant->id,
            'reason' => 'Pengajuan organizer untuk event kuliner',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($verifier)->post(route('admin.organizers.reject', $request->id), [
            'rejection_reason' => 'Dokumen terindikasi palsu atau tidak valid',
            'rejection_notes' => 'Nomor izin usaha tidak terdaftar di sistem OSS.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('organizer_requests', [
            'id' => $request->id,
            'status' => 'rejected',
            'rejection_reason' => 'Dokumen terindikasi palsu atau tidak valid',
            'rejection_notes' => 'Nomor izin usaha tidak terdaftar di sistem OSS.',
            'reviewed_by' => $verifier->id,
        ]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $verifier->id,
            'action' => 'reject_organizer',
        ]);
    }

    public function test_reject_organizer_requires_mandatory_rejection_reason(): void
    {
        $verifier = User::factory()->create(['role' => 'admin_verifier']);
        $participant = User::factory()->create(['role' => 'participant']);

        $request = OrganizerRequests::create([
            'user_id' => $participant->id,
            'reason' => 'Pengajuan organizer',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($verifier)->post(route('admin.organizers.reject', $request->id), [
            'rejection_reason' => '',
        ]);

        $response->assertSessionHasErrors('rejection_reason');
    }

    public function test_cs_can_confirm_participant_ticket(): void
    {
        $adminCs = User::factory()->create(['role' => 'admin_cs']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $participant = User::factory()->create(['role' => 'participant']);
        $category = EventCategory::factory()->create();

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'name' => 'Laravel Conference Test',
            'description' => 'Event test description for CS confirmation test.',
            'event_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'location' => 'Resinda Karawang',
            'status' => 'published',
        ]);

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'status' => 'pending',
            'registered_at' => now(),
        ]);

        $response = $this->actingAs($adminCs)->post(route('admin.cs.confirm', $registration->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'confirmed',
        ]);

        $this->assertDatabaseHas('event_passes', [
            'registration_id' => $registration->id,
        ]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $adminCs->id,
            'action' => 'confirm_ticket_cs',
        ]);
    }

    public function test_superadmin_can_force_reset_another_admin_password(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $admin = User::factory()->create([
            'role' => 'admin_cs',
            'password' => Hash::make('oldpassword123'),
        ]);

        $response = $this->actingAs($superadmin)->put(route('admin.staff.force-password', $admin->id), [
            'new_password' => 'newforcedpassword123',
        ]);

        $response->assertRedirect(route('admin.staff.index'));
        $admin->refresh();

        $this->assertTrue(Hash::check('newforcedpassword123', $admin->password));
        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $superadmin->id,
            'action' => 'force_reset_password',
        ]);
    }

    public function test_admin_can_update_own_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'password' => Hash::make('currentpassword123'),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.profile.password'), [
            'current_password' => 'currentpassword123',
            'password' => 'brandnewpassword123',
            'password_confirmation' => 'brandnewpassword123',
        ]);

        $response->assertRedirect();
        $admin->refresh();

        $this->assertTrue(Hash::check('brandnewpassword123', $admin->password));
        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $admin->id,
            'action' => 'change_own_password',
        ]);
    }

    public function test_admin_and_participant_cannot_access_organizer_workspace(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $participant = User::factory()->create(['role' => 'participant']);
        $organizer = User::factory()->create(['role' => 'organizer']);

        $this->actingAs($superadmin)
            ->get(route('organizer.dashboard'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($participant)
            ->get(route('organizer.dashboard'))
            ->assertRedirect(route('participant.become-organizer'));

        $this->actingAs($organizer)
            ->get(route('organizer.dashboard'))
            ->assertStatus(200);
    }
}
