<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

class StoreFactory extends Factory
{
    protected $model = Store::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'level_id' => Level::query()->inRandomOrder()->value('id')
                ?? Level::factory()->retail()->create()->id,
        ];
    }

    /**
     * Store level: Toko Pusat
     */
    public function pusat(): static
    {
        return $this->state(fn () => [
            'level_id' => Level::firstOrCreate(['name' => 'Toko Pusat'])->id,
        ]);
    }

    /**
     * Store level: Toko Cabang
     */
    public function cabang(): static
    {
        return $this->state(fn () => [
            'level_id' => Level::firstOrCreate(['name' => 'Toko Cabang'])->id,
        ]);
    }

    /**
     * Store level: Toko Retail
     */
    public function retail(): static
    {
        return $this->state(fn () => [
            'level_id' => Level::firstOrCreate(['name' => 'Toko Retail'])->id,
        ]);
    }
}
