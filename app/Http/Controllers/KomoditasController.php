<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KomoditasController extends Controller
{
    public function index()
    {
        // Mock data komoditas
        $komoditas = [
            ['id' => 1, 'nama' => 'Beras Premium', 'satuan' => 'Kg', 'kategori' => 'Beras'],
            ['id' => 2, 'nama' => 'Gula Pasir', 'satuan' => 'Kg', 'kategori' => 'Gula'],
            ['id' => 3, 'nama' => 'Minyak Goreng Curah', 'satuan' => 'Liter', 'kategori' => 'Minyak Goreng'],
        ];

        $kategori = [
            ['id' => 1, 'nama' => 'Beras'],
            ['id' => 2, 'nama' => 'Gula'],
            ['id' => 3, 'nama' => 'Minyak Goreng'],
            ['id' => 4, 'nama' => 'Tepung'],
        ];

        return view('admin.stok.komoditas', compact('komoditas', 'kategori'));
    }
}
