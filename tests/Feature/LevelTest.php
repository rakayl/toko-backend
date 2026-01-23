<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Level;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LevelTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_levels()
    {
        Level::factory()->count(3)->create();

        $user = User::factory()->create();

        $this->actingAs($user, 'api')
            ->getJson('/api/levels')
            ->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_can_create_level()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')
            ->postJson('/api/levels', ['name' => 'Gold'])
            ->assertStatus(201);

        $this->assertDatabaseHas('levels', ['name' => 'Gold']);
    }
}
