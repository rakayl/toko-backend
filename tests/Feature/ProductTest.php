<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_create_product()
    {
        $admin = User::factory()->admin()->create();
        $this->actingAsUser($admin);

        $this->postJson('/api/products', [
            'name' => 'Produk Test',
            'price' => 10000
        ])->assertStatus(201);
    }

    /** @test */
    public function kasir_cannot_create_product()
    {
        $kasir = User::factory()->kasir()->create();
        $this->actingAsUser($kasir);

        $this->postJson('/api/products', [
            'name' => 'Produk Test',
            'price' => 10000
        ])->assertStatus(403);
    }
}
