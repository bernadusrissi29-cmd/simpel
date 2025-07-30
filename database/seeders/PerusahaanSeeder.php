<?php

namespace Database\Seeders;

use App\Models\Kbli;
use App\Models\Perusahaan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PerusahaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kbli = Kbli::factory(10)->create();

        // Generate 5 perusahaan
        Perusahaan::factory(5)->create()->each(function ($perusahaan) use ($kbli) {
            // Random ambil 2-4 KBLI untuk tiap perusahaan
            $perusahaan->kbli()->attach(
                $kbli->random(rand(2, 4))->pluck('id')->toArray()
            );
        });
    }
}
