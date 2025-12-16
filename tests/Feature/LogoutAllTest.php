<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LogoutAllTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_all_requires_correct_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('mypassword'),
        ]);

        $this->actingAs($user);

        // Wrong password should return 403
        $response = $this->postJson('/perfil/logout-all', [
            'current_password' => 'wrongpass'
        ]);

        $response->assertStatus(403)
                 ->assertJson(['success' => false]);

        // Correct password should close other sessions and return success
        $response2 = $this->postJson('/perfil/logout-all', [
            'current_password' => 'mypassword'
        ]);

        $response2->assertStatus(200)
                  ->assertJson(['success' => true]);
    }
}
