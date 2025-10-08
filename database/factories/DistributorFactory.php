<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Distributor>
 */
class DistributorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_distributor' => $this->faker->company(),
            'alamat'           => $this->faker->address(),
            'kontak'           => $this->faker->phoneNumber(),
            'is_active'        => $this->faker->boolean(90), // 90% aktif
        ];
    }
}
