<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_sale_and_total()
    {
        $store = Store::factory()->create();
        $user = User::factory()->create(['store_id' => $store->id]);

        $product = Product::factory()->create([
            'store_id' => $store->id,
            'price' => 10000
        ]);

        $this->actingAs($user, 'api')
            ->postJson('/api/sales', [
                'items' => [
                    ['product_id' => $product->id, 'qty' => 2]
                ]
            ])
            ->assertStatus(201)
            ->assertJsonPath('total', 20000);
    }
}
