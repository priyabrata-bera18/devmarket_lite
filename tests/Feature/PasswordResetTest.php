<?php

namespace Tests\Feature;

use App\Mail\PasswordResetMail;
use App\Models\Admin;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_loads(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Forgot Password?')
            ->assertSee('Send Reset Link');
    }

    public function test_buyer_and_developer_can_request_and_reset_password(): void
    {
        Mail::fake();

        $buyer = Registration::create([
            'name' => 'Test Buyer',
            'email' => 'buyer_reset@example.com',
            'phone' => '9876543210',
            'password' => Hash::make('OldPassword123!'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        // Request reset link
        $this->post(route('password.email'), ['email' => $buyer->email, 'broker' => 'registrations'])
            ->assertRedirect()
            ->assertSessionHas('status', 'If an account exists with this email address, password reset instructions have been sent.');

        $capturedUrl = null;
        Mail::assertSent(PasswordResetMail::class, function ($mail) use ($buyer, &$capturedUrl) {
            $capturedUrl = $mail->resetUrl;
            return $mail->hasTo($buyer->email);
        });

        // Parse token from reset URL
        $path = parse_url($capturedUrl, PHP_URL_PATH);
        $token = basename($path);

        // Reset password
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $buyer->email,
            'broker' => 'registrations',
            'password' => 'NewPassword456!',
            'password_confirmation' => 'NewPassword456!',
        ])->assertRedirect(route('login'));

        $buyer->refresh();
        $this->assertTrue(Hash::check('NewPassword456!', $buyer->password));
        $this->assertFalse(Hash::check('OldPassword123!', $buyer->password));

        // Reused token is rejected
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $buyer->email,
            'broker' => 'registrations',
            'password' => 'AnotherPass789!',
            'password_confirmation' => 'AnotherPass789!',
        ])->assertSessionHasErrors('email');
    }

    public function test_unknown_email_returns_generic_message_without_sending_mail(): void
    {
        Mail::fake();

        $this->post(route('password.email'), ['email' => 'nobody@example.com', 'broker' => 'registrations'])
            ->assertRedirect()
            ->assertSessionHas('status', 'If an account exists with this email address, password reset instructions have been sent.');

        Mail::assertNothingSent();
    }

    public function test_expired_and_invalid_tokens_are_rejected(): void
    {
        $user = Registration::create([
            'name' => 'Dev User',
            'email' => 'dev_reset@example.com',
            'phone' => '9876543211',
            'password' => Hash::make('OldPassword123!'),
            'role' => 'developer',
            'status' => 'active',
        ]);

        DB::table('password_reset_tokens')->insert([
            'email' => 'registrations:' . $user->email,
            'token' => Hash::make('expired-token-123'),
            'created_at' => now()->subMinutes(120),
        ]);

        $this->post(route('password.update'), [
            'token' => 'expired-token-123',
            'email' => $user->email,
            'broker' => 'registrations',
            'password' => 'NewPassword456!',
            'password_confirmation' => 'NewPassword456!',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_reset_is_isolated_from_registration_with_same_email(): void
    {
        Mail::fake();

        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'shared@example.com',
            'password' => Hash::make('AdminOldPass!'),
        ]);

        $buyer = Registration::create([
            'name' => 'Buyer User',
            'email' => 'shared@example.com',
            'phone' => '9876543212',
            'password' => Hash::make('BuyerOldPass!'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $this->post(route('password.email'), ['email' => 'shared@example.com', 'broker' => 'admins'])
            ->assertRedirect();

        $capturedUrl = null;
        Mail::assertSent(PasswordResetMail::class, function ($mail) use (&$capturedUrl) {
            $capturedUrl = $mail->resetUrl;
            return true;
        });

        $token = basename(parse_url($capturedUrl, PHP_URL_PATH));

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'shared@example.com',
            'broker' => 'admins',
            'password' => 'AdminNewPass!',
            'password_confirmation' => 'AdminNewPass!',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('AdminNewPass!', $admin->fresh()->password));
        $this->assertTrue(Hash::check('BuyerOldPass!', $buyer->fresh()->password));
    }
}
