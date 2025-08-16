<?php

namespace App\Http\Controllers;

use App\Models\Kbli;
use App\Models\Category;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    //
    public function index(Request $request)
    {
        $totalPerusahaan = Perusahaan::count();
        $perusahaanTahunIni = Perusahaan::whereYear('tanggal_terbit_oss', now()->year)->count();
        $totalKbli = Kbli::count();
        $perusahaanTop = Perusahaan::withCount('kblis')->orderByDesc('kblis_count')->limit(5)->get();
        $kategoriTop = Category::select('kategori.nama', DB::raw('COUNT(perusahaan_kbli.id) as total'))
            ->leftJoin('kbli', function ($join) {
                $join->on(DB::raw("LEFT(kbli.kode_kbli, 2)"), '=', 'kategori.kode_kategori');
            })
            ->leftJoin('perusahaan_kbli', 'perusahaan_kbli.kbli_id', '=', 'kbli.id')
            ->groupBy('kategori.nama')
            ->orderByDesc('total')
            ->first();

        $trend = Perusahaan::select(
            DB::raw('YEAR(tanggal_terbit_oss) as tahun'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('tanggal_terbit_oss', '>=', '2018')
            ->groupBy('tahun')
            ->orderBy('tahun', 'asc')
            ->get();

        $trendLabels = $trend->pluck('tahun');
        $trendData = $trend->pluck('total');

        // Distribusi perusahaan per kategori (untuk pie chart)
        $distribusiKategori = Category::select('kategori.nama', DB::raw('COUNT(perusahaan_kbli.id) as total'))
            ->leftJoin('kbli', function ($join) {
                $join->on(DB::raw("LEFT(kbli.kode_kbli, 2)"), '=', 'kategori.kode_kategori');
            })
            ->leftJoin('perusahaan_kbli', 'perusahaan_kbli.kbli_id', '=', 'kbli.id')
            ->groupBy('kategori.nama')
            ->orderByDesc('total')
            ->get();

        $kategoriLabels = $distribusiKategori->pluck('nama');
        $kategoriData = $distribusiKategori->pluck('total');

        // Top 5 KBLI Terpopuler
        // Ambil daftar tahun yang tersedia dari tabel perusahaan
        $daftarTahun = Perusahaan::selectRaw('YEAR(tanggal_terbit_oss) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        $query = Kbli::select('kode_kbli', 'judul_kbli', DB::raw('COUNT(perusahaan_kbli.id) as total'))
            ->join('perusahaan_kbli', 'perusahaan_kbli.kbli_id', '=', 'kbli.id')
            ->join('perusahaan', 'perusahaan.id', '=', 'perusahaan_kbli.perusahaan_id')
            ->groupBy('kode_kbli', 'judul_kbli');

        // Filter jika tahun dipilih
        if ($request->filled('tahun')) {
            $query->whereYear('perusahaan.tanggal_terbit_oss', $request->tahun);
        }

        $topKbli = $query->orderByDesc('total')->limit(5)->get();

        $topKbliKode = $topKbli->pluck('kode_kbli');
        $topKbliLabels = $topKbli->pluck('judul_kbli');
        $topKbliData = $topKbli->pluck('total');
        $stats = [
            [
                'label' => 'Total Perusahaan',
                'value' => number_format($totalPerusahaan),
                'color' => 'text-blue-600',
            ],
            [
                'label' => 'Perusahaan Tahun Ini',
                'value' => number_format($perusahaanTahunIni),
                'color' => 'text-green-600',
            ],
            [
                'label' => 'Total KBLI',
                'value' => number_format($totalKbli),
                'color' => 'text-purple-600',
            ],
            [
                'label' => 'Kategori Terpopuler',
                'value' => $kategoriTop->nama,
                'color' => 'text-red-600',
            ],
        ];
        return view('admin.dashboard', compact(
            'stats',
            'perusahaanTop',
            'daftarTahun',
            'trendLabels',
            'trendData',
            'kategoriLabels',
            'kategoriData',
            'topKbliKode',
            'topKbliLabels',
            'topKbliData'
        ));
    }
}
