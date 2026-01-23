<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_only_from_user_store()
    {
        $store = Store::factory()->create();
        $user = User::factory()->create(['store_id' => $store->id]);

        Product::factory()->create(['store_id' => $store->id]);

        $this->actingAs($user, 'api')
            ->getJson('/api/products')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
