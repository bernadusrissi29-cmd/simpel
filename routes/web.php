<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KbliController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::prefix('admin')->group(function () {
    // Route::get('/perusahaan', [AdminController::class, 'index'])->name('perusahaan.index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/perusahaan', [AdminController::class, 'index'])->name('admin.perusahaan.index');

    // API endpoints
    Route::get('/perusahaan/data', [AdminController::class, 'getData'])->name('admin.perusahaan.data');
    Route::get('/perusahaan/years', [AdminController::class, 'getYears'])->name('admin.perusahaan.years');
    Route::get('/perusahaan/{id}', [AdminController::class, 'show'])->name('admin.perusahaan.show');
    Route::get('/create/perusahaan', [AdminController::class, 'create'])->name('admin.perusahaan.create');
    Route::get('/edit/perusahaan/{id}', [AdminController::class, 'edit'])->name('admin.perusahaan.edit');
    Route::post('/perusahaan', [AdminController::class, 'store'])->name('admin.perusahaan.store');
    Route::put('/perusahaan/{id}', [AdminController::class, 'update'])->name('admin.perusahaan.update');
    Route::delete('/perusahaan/{id}', [AdminController::class, 'destroy'])->name('admin.perusahaan.destroy');
    // Export routes
    Route::get('/perusahaan/export/excel', [AdminController::class, 'exportExcel'])->name('admin.perusahaan.export.excel');
    Route::get('/perusahaan/export/pdf', action: [AdminController::class, 'exportPdf'])->name('admin.perusahaan.export.pdf');

    Route::get('/kbli', [KbliController::class, 'index'])->name('admin.kbli.index');
    Route::get('/kbli/options', [AdminController::class, 'options'])->name('admin.kbli.options');
    Route::get('/kbli/search-perusahaan', [AdminController::class, 'searchPerusahaan']);

    // API endpoints
    Route::get('/kbli/data', [KbliController::class, 'getData'])->name('admin.kbli.data');
    Route::get('/kbli/{id}', [KbliController::class, 'show'])->name('admin.kbli.show');
    Route::post('/kbli', [KbliController::class, 'store'])->name('admin.kbli.store');
    Route::put('/kbli/{id}', [KbliController::class, 'update'])->name('admin.kbli.update');
    Route::delete('/kbli/{id}', [KbliController::class, 'destroy'])->name('admin.kbli.destroy');
    Route::post('/import-perusahaan', [ImportController::class, 'import'])->name('import.perusahaan');

    // Export routes
    Route::get('/kbli/export/excel', [KbliController::class, 'exportExcel'])->name('admin.kbli.export.excel');
    Route::get('/kbli/export/pdf', [KbliController::class, 'exportPdf'])->name('admin.kbli.export.pdf');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Redirect root to admin panel
Route::get('/', function () {
    return redirect()->route('admin.perusahaan.index');
});
require __DIR__ . '/auth.php';
