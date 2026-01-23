<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $users = User::factory()->createAllRoles();
        $this->actingAsUser($users['kasir']);

        $product = Product::factory()->create([
            'store_id' => $users['kasir']->store_id,
            'price' => 10000,
        ]);

        $this->postJson('/api/cart', [
            'product_id' => $product->id,
            'qty' => 2,
        ]);
    }

    public function test_kasir_can_checkout()
    {
        $this->postJson('/api/sales', [
            'method' => 'cash',
            'paid_amount' => 30000,
        ])->assertStatus(201);

        $this->assertDatabaseCount('sales', 1);
        $this->assertDatabaseCount('sale_items', 1);
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_checkout_fails_if_paid_amount_insufficient()
    {
        $this->postJson('/api/sales', [
            'method' => 'cash',
            'paid_amount' => 10000,
        ])->assertStatus(422);
    }
}
