<?php

namespace Database\Seeders;

use App\Models\Stok;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Produk;
use App\Models\Periode;
use App\Models\Komoditas;
use App\Models\Distributor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // $this->call([
        //     PerusahaanSeeder::class,
        // ]);
        // Buat data distributor & komoditas
        Distributor::factory(10)->create();
        Komoditas::factory(5)->create();

        // Produk (harus ada komoditas dulu)
        Produk::factory(15)->create();

        // Periode (misal 24 bulan)
        Periode::factory(24)->create();

        // Stok (dummy transaksi)
        $this->call(StokSeeder::class); // panggil stok seeder
    }
}
