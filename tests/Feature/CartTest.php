<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected $users;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->users = User::factory()->createAllRoles();
        $this->actingAsUser($this->users['kasir']);

        $this->product = Product::factory()->create([
            'store_id' => $this->users['kasir']->store_id,
            'price' => 10000,
        ]);
    }

    public function test_kasir_can_add_item_to_cart()
    {
        $this->postJson('/api/cart', [
            'product_id' => $this->product->id,
            'qty' => 2,
        ])->assertStatus(200);

        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_kasir_can_remove_item_from_cart()
    {
        $this->postJson('/api/cart', [
            'product_id' => $this->product->id,
            'qty' => 1,
        ]);

        $item = CartItem::first();

        $this->deleteJson("/api/cart/{$item->id}")
            ->assertStatus(200);

        $this->assertDatabaseCount('cart_items', 0);
    }
}
