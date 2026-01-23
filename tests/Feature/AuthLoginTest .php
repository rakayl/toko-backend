<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class AuthUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_profile()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'api')
            ->postJson('/api/update', [
                'name' => 'Updated Name',
                'email' => 'new@mail.com',
            ]);

        $response->assertStatus(200)
                 ->assertJsonPath('name', 'Updated Name');
    }

    public function test_user_can_update_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('old'),
        ]);

        $this->actingAs($user, 'api')
            ->postJson('/api/update', [
                'password' => 'newpassword',
                'password_confirmation' => 'newpassword',
            ])->assertStatus(200);

        $this->assertTrue(Hash::check(
            'newpassword',
            $user->refresh()->password
        ));
    }

    public function test_update_requires_auth()
    {
        $this->postJson('/api/update')
            ->assertStatus(401);
    }
}
