<?php

namespace Database\Factories;

use App\Models\Komoditas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_produk'  => $this->faker->word(),
            'satuan'       => $this->faker->randomElement(['kg', 'liter', 'unit']),
            'komoditas_id' => Komoditas::inRandomOrder()->first()?->id ?? Komoditas::factory(),
            'is_active'    => true,
        ];
    }
}
