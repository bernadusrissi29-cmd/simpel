<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/kbli', function () {
    return response()->json(
        \App\Models\Kbli::select('id', 'kode_kbli', 'judul_kbli')
            ->orderBy('kode_kbli')
            ->get()
    );
});

Route::post('/kbli', function (Request $request) {
    $request->validate([
        'kode_kbli' => 'required|unique:kbli',
        'judul_kbli' => 'required'
    ]);

    $kbli = \App\Models\Kbli::create($request->only(['kode_kbli', 'judul_kbli']));

    return response()->json([
        'success' => true,
        'data' => $kbli
    ]);
});
