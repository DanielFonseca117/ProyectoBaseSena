<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class DeleteAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_delete_account_requires_confirmation_and_deletes_user()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        // Incorrect confirmation
        $response = $this->deleteJson('/perfil', [
            'confirm' => 'NO'
        ]);

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);

        // Correct confirmation
        $response2 = $this->deleteJson('/perfil', [
            'confirm' => 'ELIMINAR'
        ]);

        $response2->assertStatus(200)
                  ->assertJson(['success' => true, 'logout_now' => true]);

        // Debug: record if the row still exists right after the request
        $exists = \DB::table('users')->where('id', $user->id)->exists();
        \Illuminate\Support\Facades\Log::error('TestDeleteAccount - exists='.($exists ? '1' : '0'));

        $rows = \DB::table('users')->select('id', 'email')->get()->map(function($r){ return (array) $r; })->toArray();
        \Illuminate\Support\Facades\Log::error('TestDeleteAccount - rows after delete: '.json_encode($rows));

        // Reconnect DB to ensure we see committed changes made by the controller in a different connection/transaction
        \DB::disconnect();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
