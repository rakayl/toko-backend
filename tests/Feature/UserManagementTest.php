<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_users()
    {
        User::factory()->count(3)->create();

        $admin = User::factory()->create();

        $this->actingAs($admin, 'api')
            ->getJson('/api/user')
            ->assertStatus(200);
    }

    public function test_delete_user()
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($admin, 'api')
            ->deleteJson("/api/user/{$user->id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id
        ]);
    }
}
