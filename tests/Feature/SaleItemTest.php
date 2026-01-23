<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\SaleItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SaleItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_sale_items()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')
            ->getJson('/api/sale-items')
            ->assertStatus(200);
    }
}
