<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_password_reset_code_and_see_password_screen(): void
    {
        Mail::fake();

        $user = User::create([
            'name' => 'Reset Student',
            'email' => 'reset.student@gmail.com',
            'email_verified_at' => now(),
            'password' => 'old-password',
            'role' => 'student',
            'student_type' => 'continuing',
            'student_id' => '901015690',
            'disability' => 'no',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => ' reset.student@gmail.com ',
        ]);

        $response
            ->assertRedirect(route('password.verify', ['email' => 'reset.student@gmail.com']))
            ->assertSessionHas('status', 'A verification code has been sent to your email. Enter it below with your new password.');

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => $user->email,
        ]);
    }

    public function test_user_can_change_password_with_email_verification_code(): void
    {
        $user = User::create([
            'name' => 'Reset Student',
            'email' => 'change.student@gmail.com',
            'email_verified_at' => now(),
            'password' => 'old-password',
            'role' => 'student',
            'student_type' => 'continuing',
            'student_id' => '901015691',
            'disability' => 'no',
            'password_temporary' => true,
            'temporary_password_expires_at' => now()->addDay(),
            'temporary_password_plain' => 'old-password',
        ]);

        $code = '123456';
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($code),
            'created_at' => now(),
        ]);

        $response = $this->post(route('password.store'), [
            'token' => $code,
            'email' => 'change.student@gmail.com',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Your password has been changed. You can now sign in with the new password.');

        $user->refresh();

        $this->assertTrue(Hash::check('new-password-123', $user->password));
        $this->assertFalse($user->password_temporary);
        $this->assertNull($user->temporary_password_expires_at);
        $this->assertNull($user->temporary_password_plain);
    }
}
