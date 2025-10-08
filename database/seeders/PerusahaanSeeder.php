<?php

namespace Database\Seeders;

use App\Models\Kbli;
use App\Models\PelakuUsaha;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PerusahaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kbli = Kbli::all("id");

        // Generate 5 pelaku_usaha
        PelakuUsaha::factory(100)->create()->each(function ($pelaku_usaha) use ($kbli) {
            // Random ambil 2-4 KBLI untuk tiap pelaku_usaha
            $pelaku_usaha->kblis()->attach(
                $kbli->random(rand(2, 4))->pluck('id')->toArray()
            );
        });
    }
}
