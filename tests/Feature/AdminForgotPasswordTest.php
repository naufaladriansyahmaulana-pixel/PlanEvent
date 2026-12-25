<?php

namespace Tests\Feature;

use App\Http\Controllers\AdminAuthController;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_request_password_reset_and_otp_is_sent_to_superadmin(): void
    {
        $admin = User::factory()->create([
            'name' => 'admincs',
            'email' => 'cs@planevent.com',
            'role' => 'admin_cs',
        ]);

        $response = $this->post(route('admin.password.email'), [
            'username' => 'admincs',
        ]);

        $response->assertRedirect(route('admin.password.otp'));
        $this->assertEquals($admin->id, session('admin_reset_target_id'));

        // OTP must be generated strictly for the master superadmin email
        $this->assertDatabaseHas('email_otps', [
            'email' => AdminAuthController::SUPERADMIN_SECURITY_EMAIL,
            'type' => 'admin_forgot_password',
        ]);
    }

    public function test_non_admin_cannot_request_admin_password_reset(): void
    {
        User::factory()->create([
            'name' => 'regularuser',
            'email' => 'user@gmail.com',
            'role' => 'participant',
        ]);

        $response = $this->post(route('admin.password.email'), [
            'username' => 'regularuser',
        ]);

        $response->assertSessionHasErrors('username');
    }

    public function test_admin_can_verify_otp_and_reset_password(): void
    {
        $admin = User::factory()->create([
            'name' => 'adminverifier',
            'email' => 'verifier@planevent.com',
            'role' => 'admin_verifier',
            'password' => Hash::make('oldpassword123'),
        ]);

        EmailOtp::create([
            'email' => AdminAuthController::SUPERADMIN_SECURITY_EMAIL,
            'otp' => '654321',
            'type' => 'admin_forgot_password',
            'expires_at' => now()->addMinutes(10),
        ]);

        session([
            'admin_reset_target_id' => $admin->id,
            'admin_reset_target_name' => $admin->name,
            'admin_reset_target_role' => $admin->role_label,
        ]);

        // Submit valid OTP
        $response = $this->post(route('admin.password.otp.verify'), [
            'otp' => '654321',
        ]);

        $response->assertRedirect(route('admin.password.reset'));
        $this->assertTrue(session('admin_reset_otp_verified'));

        // Update password
        $updateResponse = $this->post(route('admin.password.update'), [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $updateResponse->assertRedirect(route('admin.login'));
        $this->assertTrue(Hash::check('newpassword123', $admin->fresh()->password));
    }
}
