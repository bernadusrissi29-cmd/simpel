<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kategori')->insert([
            ['id' => 1, 'nama' => 'perdagangan eceran', 'kode_kategori' => '47'],
            ['id' => 2, 'nama' => 'perdagangan besar', 'kode_kategori' => '46'],
            ['id' => 3, 'nama' => 'perdagangan dan reparasi kendaraan', 'kode_kategori' => '45'],
            ['id' => 4, 'nama' => 'aktivitas IT dan konsultasi', 'kode_kategori' => '62'],
        ]);
    }
}
