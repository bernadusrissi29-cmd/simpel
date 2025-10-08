<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Periode>
 */
class PeriodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    private static $counter = 0;

    public function definition(): array
    {
        $startYear = 2023;
        $bulan = (self::$counter % 12) + 1;
        $tahun = $startYear + intdiv(self::$counter, 12);
        self::$counter++;

        $namaBulan = date('M', mktime(0, 0, 0, $bulan, 1));

        return [
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'nama_periode' => $namaBulan . '-' . $tahun,
            'is_active'    => true,
        ];
    }
}
