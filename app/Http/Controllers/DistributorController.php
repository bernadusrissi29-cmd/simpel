<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index()
    {
        // Mock data distributor
        $distributors = [
            ['id' => 1, 'nama' => 'PT. Sumber Makmur', 'alamat' => 'Jl. Raya No. 123', 'kontak' => '081234567890'],
            ['id' => 2, 'nama' => 'CV. Berkah Jaya', 'alamat' => 'Jl. Perdagangan No. 45', 'kontak' => '081345678901'],
            ['id' => 3, 'nama' => 'UD. Mitra Sejahtera', 'alamat' => 'Jl. Industri No. 67', 'kontak' => '081456789012'],
        ];

        return view('admin.distributor.index', compact('distributors'));
    }

    public function create()
    {
        return view('admin.distributor.create');
    }

    public function store(Request $request)
    {
        // Logic untuk menyimpan distributor
        return redirect()->route('admin.distributor.index')->with('success', 'Distributor berhasil ditambahkan');
    }
}
