<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distributor;
use App\Models\Produk;
use App\Models\Periode;
use App\Models\Stok;

class StokSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan dulu supaya tidak duplicate
        Stok::truncate();

        $distributors = Distributor::all();
        $produks      = Produk::all();
        $periodes     = Periode::all();

        foreach ($distributors as $d) {
            foreach ($produks as $p) {
                foreach ($periodes as $per) {

                    // Biar tidak semua kombinasi diisi → random 50%
                    if (rand(0, 1)) {
                        $stokAwal   = fake()->numberBetween(50, 200);
                        $pengadaan  = fake()->numberBetween(10, 100);
                        $penyaluran = fake()->numberBetween(5, 150);

                        $jumlah     = $stokAwal + $pengadaan;
                        $stokAkhir  = max($jumlah - $penyaluran, 0);

                        Stok::create([
                            'distributor_id' => $d->id,
                            'produk_id'      => $p->id,
                            'periode_id'     => $per->id,
                            'harga'          => fake()->randomFloat(2, 10000, 100000),
                            'stok_awal'      => $stokAwal,
                            'pengadaan'      => $pengadaan,
                            'jumlah'         => $jumlah,
                            'penyaluran'     => $penyaluran,
                            'stok_akhir'     => $stokAkhir,
                        ]);
                    }
                }
            }
        }
    }
}
