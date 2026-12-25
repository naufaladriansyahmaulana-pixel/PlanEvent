<?php

namespace Tests\Feature;

use App\Models\EmailOtp;
use App\Models\User;
use App\Services\PHPMailerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Mockery\MockInterface;
use Tests\TestCase;

class AuthOtpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mock PHPMailerService to simulate successful email delivery
        $this->mock(PHPMailerService::class, function (MockInterface $mock) {
            $mock->shouldReceive('sendRegistrationOtp')
                ->byDefault()
                ->andReturn(['success' => true, 'message' => 'Email sent.', 'error' => null]);

            $mock->shouldReceive('sendPasswordResetOtp')
                ->byDefault()
                ->andReturn(['success' => true, 'message' => 'Email sent.', 'error' => null]);
        });
    }

    public function test_user_registration_creates_unverified_account_and_generates_otp(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'secret12345',
            'terms' => 'on',
        ]);

        $response->assertRedirect(route('verification.otp'));
        $response->assertSessionHas('verify_email', 'budi@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'name' => 'Budi Santoso',
            'email_verified_at' => null,
        ]);

        $this->assertDatabaseHas('email_otps', [
            'email' => 'budi@example.com',
            'type' => 'registration',
        ]);
    }

    public function test_user_cannot_register_with_duplicate_verified_email(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'password' => Hash::make('secret12345'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post(route('register'), [
            'name' => 'Another User',
            'email' => 'existing@example.com',
            'password' => 'secret12345',
            'terms' => 'on',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_verify_email_with_valid_otp_and_login(): void
    {
        $user = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => null,
        ]);

        EmailOtp::create([
            'email' => 'siti@example.com',
            'otp' => '654321',
            'type' => 'registration',
            'expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->post(route('verification.otp.submit'), [
            'email' => 'siti@example.com',
            'otp' => '654321',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertNotNull($user->email_verified_at);

        $this->assertDatabaseMissing('email_otps', [
            'email' => 'siti@example.com',
            'type' => 'registration',
        ]);
    }

    public function test_verification_fails_with_invalid_or_expired_otp(): void
    {
        User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => null,
        ]);

        EmailOtp::create([
            'email' => 'andi@example.com',
            'otp' => '112233',
            'type' => 'registration',
            'expires_at' => now()->subMinutes(1), // expired
        ]);

        $response = $this->post(route('verification.otp.submit'), [
            'email' => 'andi@example.com',
            'otp' => '112233',
        ]);

        $response->assertSessionHasErrors('otp');
        $this->assertGuest();
    }

    public function test_verification_is_locked_out_after_three_failed_attempts(): void
    {
        User::create([
            'name' => 'Bambang',
            'email' => 'bambang@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => null,
        ]);

        EmailOtp::create([
            'email' => 'bambang@example.com',
            'otp' => '999888',
            'type' => 'registration',
            'expires_at' => now()->addMinutes(10),
        ]);

        // Attempt 1: wrong OTP
        $this->post(route('verification.otp.submit'), [
            'email' => 'bambang@example.com',
            'otp' => '000001',
        ])->assertSessionHasErrors('otp');

        // Attempt 2: wrong OTP
        $this->post(route('verification.otp.submit'), [
            'email' => 'bambang@example.com',
            'otp' => '000002',
        ])->assertSessionHasErrors('otp');

        // Attempt 3: wrong OTP
        $this->post(route('verification.otp.submit'), [
            'email' => 'bambang@example.com',
            'otp' => '000003',
        ])->assertSessionHasErrors('otp');

        // Attempt 4: Even with CORRECT OTP, should be locked out!
        $response = $this->post(route('verification.otp.submit'), [
            'email' => 'bambang@example.com',
            'otp' => '999888',
        ]);

        $response->assertSessionHasErrors('otp');
        $this->assertGuest();
    }

    public function test_unverified_user_attempting_login_is_redirected_to_otp_verification(): void
    {
        User::create([
            'name' => 'Doni Siregar',
            'email' => 'doni@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => null,
        ]);

        $response = $this->post(route('login'), [
            'email' => 'doni@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('verification.otp'));
        $response->assertSessionHas('verify_email', 'doni@example.com');
        $this->assertGuest();
    }

    public function test_user_can_request_password_reset_otp(): void
    {
        User::create([
            'name' => 'Clara Oswald',
            'email' => 'clara@example.com',
            'password' => Hash::make('secret12345'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post(route('password.email'), [
            'email' => 'clara@example.com',
        ]);

        $response->assertRedirect(route('password.otp'));
        $response->assertSessionHas('reset_password_email', 'clara@example.com');

        $this->assertDatabaseHas('email_otps', [
            'email' => 'clara@example.com',
            'type' => 'forgot_password',
        ]);
    }

    public function test_user_can_verify_password_reset_otp(): void
    {
        User::create([
            'name' => 'Clara Oswald',
            'email' => 'clara@example.com',
            'password' => Hash::make('secret12345'),
            'email_verified_at' => now(),
        ]);

        EmailOtp::create([
            'email' => 'clara@example.com',
            'otp' => '889900',
            'type' => 'forgot_password',
            'expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->post(route('password.otp.submit'), [
            'email' => 'clara@example.com',
            'otp' => '889900',
        ]);

        $response->assertRedirect(route('password.reset'));
        $response->assertSessionHas('password_reset_verified', true);
        $response->assertSessionHas('reset_password_email', 'clara@example.com');

        $this->assertDatabaseMissing('email_otps', [
            'email' => 'clara@example.com',
            'type' => 'forgot_password',
        ]);
    }

    public function test_user_can_reset_password_with_new_password_and_login(): void
    {
        $user = User::create([
            'name' => 'Clara Oswald',
            'email' => 'clara@example.com',
            'password' => Hash::make('oldpassword'),
            'email_verified_at' => now(),
        ]);

        $response = $this->withSession([
            'password_reset_verified' => true,
            'reset_password_email' => 'clara@example.com',
        ])->post(route('password.update'), [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('login'));

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));

        // Test logging in with the new password
        $loginResponse = $this->post(route('login'), [
            'email' => 'clara@example.com',
            'password' => 'newpassword123',
        ]);

        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_verify_otp_view_can_be_rendered(): void
    {
        User::create([
            'name' => 'Maya',
            'email' => 'maya@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => null,
        ]);

        $response = $this->withSession(['verify_email' => 'maya@example.com'])
            ->get(route('verification.otp'));

        $response->assertStatus(200);
        $response->assertSee('Check your inbox');
        $response->assertSee('maya@example.com');
    }

    public function test_forgot_password_view_can_be_rendered(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
        $response->assertSee('Forgot password?');
        $response->assertSee('Kirim Kode OTP Reset');
    }

    public function test_forgot_password_otp_view_can_be_rendered(): void
    {
        $response = $this->withSession(['reset_password_email' => 'maya@example.com'])
            ->get(route('password.otp'));

        $response->assertStatus(200);
        $response->assertSee('Enter reset code');
        $response->assertSee('maya@example.com');
    }

    public function test_reset_password_view_can_be_rendered(): void
    {
        $response = $this->withSession([
            'password_reset_verified' => true,
            'reset_password_email' => 'maya@example.com',
        ])->get(route('password.reset'));

        $response->assertStatus(200);
        $response->assertSee('Set new password');
        $response->assertSee('Simpan Password Baru');
    }
}
