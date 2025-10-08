<?php

namespace Database\Factories;

use App\Models\PelakuUsaha;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PelakuUsaha>
 */
class PerusahaanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = PelakuUsaha::class;
    public function definition(): array
    {
        return [
            'nama_pelaku_usaha'    => $this->faker->company,
            'alamat_usaha'       => $this->faker->address,
            'nib'                => strtoupper($this->faker->bothify('NIB-#######')),
            'tanggal_terbit_oss' => $this->faker->date(),
            'no_telp'            => $this->faker->numberBetween,
        ];
    }
}
