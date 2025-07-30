<?php

namespace Database\Factories;

use App\Models\Kbli;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kbli>
 */
class KbliFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Kbli::class;
    public function definition(): array
    {
        return [
            // 'id_perusahaan' akan diisi di dalam seeder
            'kode_kbli' => $this->faker->randomNumber(5, true),
            'judul_kbli' => $this->faker->words(3, true),
        ];
    }
}
