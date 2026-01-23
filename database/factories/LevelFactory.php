<?php

namespace Database\Factories;

use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

class LevelFactory extends Factory
{
    protected $model = Level::class;

    public function definition(): array
    {
        return [
            'name' => 'default',
        ];
    }

    /**
     * Level: Toko Pusat
     */
    public function pusat(): static
    {
        return $this->state(fn () => [
            'name' => 'Toko Pusat',
        ]);
    }

    /**
     * Level: Toko Cabang
     */
    public function cabang(): static
    {
        return $this->state(fn () => [
            'name' => 'Toko Cabang',
        ]);
    }

    /**
     * Level: Toko Retail
     */
    public function retail(): static
    {
        return $this->state(fn () => [
            'name' => 'Toko Retail',
        ]);
    }

    /**
     * Helper: create all levels at once
     */
    public function createAll(): array
    {
        return [
            'pusat'  => Level::factory()->pusat()->create(),
            'cabang' => Level::factory()->cabang()->create(),
            'retail' => Level::factory()->retail()->create(),
        ];
    }
}
