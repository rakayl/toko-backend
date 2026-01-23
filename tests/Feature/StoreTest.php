<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Level;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_store()
    {
        $level = Level::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user, 'api')
            ->postJson('/api/stores', [
                'name' => 'Toko A',
                'level_id' => $level->id
            ])
            ->assertStatus(201);

        $this->assertDatabaseHas('stores', ['name' => 'Toko A']);
    }
}
