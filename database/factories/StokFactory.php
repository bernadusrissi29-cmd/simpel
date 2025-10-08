<?php

namespace Database\Factories;

use App\Models\Produk;
use App\Models\Periode;
use App\Models\Distributor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Stok>
 */
class StokFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stokAwal   = $this->faker->numberBetween(50, 200);
        $pengadaan  = $this->faker->numberBetween(10, 100);
        $penyaluran = $this->faker->numberBetween(5, 150);

        $jumlah     = $stokAwal + $pengadaan;
        $stokAkhir  = max($jumlah - $penyaluran, 0);

        return [
            'distributor_id' => Distributor::inRandomOrder()->first()?->id ?? Distributor::factory(),
            'produk_id'      => Produk::inRandomOrder()->first()?->id ?? Produk::factory(),
            'periode_id'     => Periode::inRandomOrder()->first()?->id ?? Periode::factory(),
            'harga'          => $this->faker->randomFloat(2, 10000, 100000),
            'stok_awal'      => $stokAwal,
            'pengadaan'      => $pengadaan,
            'jumlah'         => $jumlah,
            'penyaluran'     => $penyaluran,
            'stok_akhir'     => $stokAkhir,
        ];
    }
}
