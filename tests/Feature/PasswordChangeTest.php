<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\PasswordChanged;

class PasswordChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_change_password_sends_email_and_forces_logout()
    {
        Mail::fake();

        $user = User::factory()->create([
            'password' => Hash::make('oldpassword'),
            'language' => 'en',
        ]);

        $this->actingAs($user);

        $response = $this->postJson('/perfil/password', [
            'current_password' => 'oldpassword',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true, 'logout_now' => true]);

        $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));

        Mail::assertQueued(PasswordChanged::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }
}
