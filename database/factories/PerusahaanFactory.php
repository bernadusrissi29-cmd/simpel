<?php

namespace Database\Factories;

use App\Models\Perusahaan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Perusahaan>
 */
class PerusahaanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Perusahaan::class;
    public function definition(): array
    {
        return [
            'nama_perusahaan'    => $this->faker->company,
            'alamat_usaha'       => $this->faker->address,
            'nib'                => strtoupper($this->faker->bothify('NIB-#######')),
            'tanggal_terbit_oss' => $this->faker->date(),
            'no_telp'            => $this->faker->numberBetween,
        ];
    }
}
