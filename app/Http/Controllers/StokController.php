<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Stok;
use App\Models\Produk;
use App\Models\Periode;
use App\Models\Komoditas;
use App\Imports\StokImport;
use App\Models\Distributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\Snappy\Facades\SnappyPdf;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Validator;

class StokController extends Controller
{
    //

    public function test()
    {
        return view('admin.stok');
    }
    public function index()
    {
        $stoks = Stok::with(['distributor', 'komoditas', 'periode'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.stok.index', compact('stoks'));
    }

    public function getData(Request $request)
    {
        // Ambil data stok dengan relasi
        $query = Stok::with(['distributor', 'komoditas', 'periode']);

        // Filter opsional
        if ($request->has('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        if ($request->has('distributor_id')) {
            $query->where('distributor_id', $request->distributor_id);
        }

        $stoks = $query->get()->map(function ($stok) {
            return [
                'id'          => $stok->id,
                'distributor' => $stok->distributor->nama_distributor,
                'komoditas'   => $stok->komoditas->nama_komoditas,
                'nama'        => $stok->nama_produk,
                'satuan'      => $stok->satuan,
                'stokAwal'    => (float) $stok->stok_awal,
                'pengadaan'   => (float) $stok->pengadaan,
                'jumlah'      => (float) $stok->stok_awal + $stok->pengadaan,
                'penyaluran'  => (float) $stok->penyaluran,
                'stokAkhir'   => (float) ($stok->stok_awal + $stok->pengadaan - $stok->penyaluran),
                'harga'       => (float) $stok->harga,
                'periode'     => $stok->periode->nama_periode,
            ];
        });

        return response()->json($stoks);
    }
    public function dashboard()
    {
        return view('admin.stok.dashboard');
    }

    // public function dashboard()
    // {
    //     // Ringkasan total stok semua komoditas
    //     $totalStok = DB::table('stok')
    //         ->selectRaw('
    //             SUM(stok_awal) as total_stok_awal,
    //             SUM(pengadaan) as total_pengadaan,
    //             SUM(jumlah) as total_jumlah,
    //             SUM(penyaluran) as total_penyaluran,
    //             SUM(stok_akhir) as total_stok_akhir
    //         ')
    //         ->first();

    //     // Top 5 distributor berdasarkan penyaluran
    //     $topDistributorByPenyaluran = DB::table('stok')
    //         ->join('distributor', 'stok.distributor_id', '=', 'distributor.id')
    //         ->selectRaw('
    //             distributor.nama_distributor,
    //             SUM(stok.penyaluran) as total_penyaluran
    //         ')
    //         ->groupBy('distributor.id', 'distributor.nama_distributor')
    //         ->orderByDesc('total_penyaluran')
    //         ->limit(5)
    //         ->get();

    //     // Top 5 distributor berdasarkan stok
    //     $topDistributorByStok = DB::table('stok')
    //         ->join('distributor', 'stok.distributor_id', '=', 'distributor.id')
    //         ->selectRaw('
    //             distributor.nama_distributor,
    //             SUM(stok.stok_akhir) as total_stok_akhir
    //         ')
    //         ->groupBy('distributor.id', 'distributor.nama_distributor')
    //         ->orderByDesc('total_stok_akhir')
    //         ->limit(5)
    //         ->get();

    //     // Stok per kategori
    //     $stokPerKategori = DB::table('stok')
    //         ->join('komoditas', 'stok.komoditas_id', '=', 'komoditas.id')
    //         ->join('kategori', 'komoditas.kategori_id', '=', 'kategori.id')
    //         ->selectRaw('
    //             kategori.nama_kategori,
    //             SUM(stok.stok_awal) as total_stok_awal,
    //             SUM(stok.pengadaan) as total_pengadaan,
    //             SUM(stok.penyaluran) as total_penyaluran,
    //             SUM(stok.stok_akhir) as total_stok_akhir
    //         ')
    //         ->groupBy('kategori.id', 'kategori.nama_kategori')
    //         ->get();

    //     // Data untuk grafik tren bulanan (6 bulan terakhir)
    //     $trendBulanan = DB::table('stok')
    //         ->join('periode', 'stok.periode_id', '=', 'periode.id')
    //         ->selectRaw('
    //             periode.bulan,
    //             periode.tahun,
    //             SUM(stok.stok_awal) as total_stok_awal,
    //             SUM(stok.pengadaan) as total_pengadaan,
    //             SUM(stok.penyaluran) as total_penyaluran,
    //             SUM(stok.stok_akhir) as total_stok_akhir
    //         ')
    //         ->groupBy('periode.id', 'periode.bulan', 'periode.tahun')
    //         ->orderBy('periode.tahun', 'desc')
    //         ->orderBy('periode.bulan', 'desc')
    //         ->limit(6)
    //         ->get()
    //         ->reverse()
    //         ->values();

    //     return view('admin.stok.dashboard', compact(
    //         'totalStok',
    //         'topDistributorByPenyaluran',
    //         'topDistributorByStok',
    //         'stokPerKategori',
    //         'trendBulanan'
    //     ));
    // }

    public function store(Request $request)
    {
        $request->validate([
            'distributor_id' => 'required|exists:distributor,id',
            'periode_id' => 'required|exists:periode,id',
            'komoditas_id' => 'required|exists:komoditas,id',
            'nama_produk' => 'required|string|max:255',
            'satuan' => 'required|string|max:10',
            'harga' => 'required|numeric|min:0',
            'stok_awal' => 'required|integer|min:0',
            'pengadaan' => 'required|integer|min:0',
            'penyaluran' => 'required|integer|min:0',
        ]);

        $stok = Stok::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data stok berhasil ditambahkan',
            'data' => $stok->load(['distributor', 'komoditas', 'periode'])
        ], 201);
    }

    public function update(Request $request, Stok $stok)
    {
        try {
            $validator = Validator::make($request->all(), [
                'distributor_id' => 'required|exists:distributor,id',
                'periode_id' => 'required|exists:periode,id',
                'komoditas_id' => 'required|exists:komoditas,id',
                'nama_produk' => 'required|string|max:255',
                'satuan' => 'required|string|max:10',
                'harga' => 'required|numeric|min:0',
                'stok_awal' => 'required|integer|min:0',
                'pengadaan' => 'required|integer|min:0',
                'penyaluran' => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $stok->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data stok berhasil diperbarui',
                'data' => $stok->load(['distributor', 'komoditas', 'periode'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Stok $stok)
    {
        $stok->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data stok berhasil dihapus'
        ]);
    }

    public function import()
    {
        return view('admin.stok.import');
    }

    // public function processImport(Request $request)
    // {
    //     // Logic untuk import Excel
    //     return redirect()->route('stok.index')->with('success', 'Data berhasil diimport');
    // }

    public function getDistributor()
    {
        return response()->json(Distributor::get(['id', 'nama_distributor']));
    }

    public function getKomoditas()
    {
        return response()->json(Komoditas::get(['id', 'nama_komoditas']));
    }

    public function getPeriode()
    {
        return response()->json(Periode::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get(['id', 'nama_periode']));
    }

    public function createDistributor(Request $request)
    {
        $request->validate([
            'nama_distributor' => 'required|string|max:255',
            'komoditas_id' => 'required|exists:komoditas,id',
            'nama_produk' => 'required|string|max:255',
            'periode_id' => 'required|exists:periode,id',
            'satuan' => 'string|max:50|nullable',
            'harga_produk' => 'required|numeric|min:0',
            'stok_awal' => 'required|integer|min:0',
            'pengadaan' => 'required|integer|min:0',
            'penyaluran' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Create distributor
            $distributor = Distributor::create([
                'nama_distributor' => $request->nama_distributor
            ]);

            // Create stock
            $stok = Stok::create([
                'nama_produk' => $request->nama_produk,
                'satuan' => $request->satuan ?? 'Kg',
                'komoditas_id' => $request->komoditas_id,
                'distributor_id' => $distributor->id,
                'produk_id' => $request->id,
                'periode_id' => $request->periode_id,
                'harga' => $request->harga_produk,
                'stok_awal' => $request->stok_awal,
                'pengadaan' => $request->pengadaan,
                'penyaluran' => $request->penyaluran,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Distributor, komoditas, dan stok berhasil ditambahkan',
                'data' => $stok->load(['distributor', 'komoditas', 'periode'])
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    public function createPeriode(Request $request)
    {
        $request->validate([
            'nama_periode' => 'required|string|max:8',
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        DB::beginTransaction();

        try {
            // Create periode
            Periode::create([
                'nama_periode' => $request->nama_periode,
                'bulan' => $request->bulan,
                'tahun' => $request->tahun
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Periode berhasil ditambahkan',
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getStatistics()
    {
        $totalProducts = Stok::count();
        $totalStock = Stok::sum('stok_akhir');
        $totalDistributed = Stok::sum('penyaluran');
        $lowStock = Stok::where('stok_akhir', '<=', 10)->count();
        // dd($totalProducts);

        return response()->json([
            'total_products' => $totalProducts,
            'total_stock' => $totalStock,
            'total_distributed' => $totalDistributed,
            'low_stock' => $lowStock
        ]);
    }

    public function exportPdf(Request $request)
    {
        try {
            // Ambil data dengan relasi
            $query = Stok::with(['distributor', 'komoditas', 'periode']);

            // Apply filters jika ada
            if ($request->has('distributor') && $request->distributor != '') {
                $query->whereHas('distributor', function ($q) use ($request) {
                    $q->where('nama_distributor', $request->distributor);
                });
            }

            if ($request->has('komoditas') && $request->komoditas != '') {
                $query->whereHas('komoditas', function ($q) use ($request) {
                    $q->where('nama_komoditas', $request->komoditas);
                });
            }

            if ($request->has('periode') && $request->periode != '') {
                $query->whereHas('periode', function ($q) use ($request) {
                    $q->where('nama_periode', $request->periode);
                });
            }

            if ($request->has('search') && $request->search != '') {
                $query->where('nama_produk', 'like', '%' . $request->search . '%');
            }

            $stokData = $query->orderBy('komoditas_id')
                ->orderBy('distributor_id')
                ->orderBy('nama_produk')
                ->get();

            // Group data by komoditas dan distributor
            $groupedData = $this->groupDataForPdf($stokData);

            // Calculate grand totals per satuan
            $grandTotals = $this->calculateGrandTotals($stokData);

            // Data untuk view
            $data = [
                'groupedData' => $groupedData,
                'grandTotals' => $grandTotals,
                'exportDate' => Carbon::now()->format('d/m/Y H:i:s'),
                'filters' => [
                    'distributor' => $request->distributor,
                    'komoditas' => $request->komoditas,
                    'periode' => $request->periode,
                    'search' => $request->search,
                ]
            ];

            // Generate PDF
            $pdf = SnappyPdf::loadView('admin.export.stok', $data)
                ->setPaper('a4')
                ->setOrientation('landscape')
                ->setOption('margin-top', 10)
                ->setOption('margin-right', 10)
                ->setOption('margin-bottom', 10)
                ->setOption('margin-left', 10)
                ->setOption('enable-local-file-access', true);

            $filename = 'data-stok-' . Carbon::now()->format('Y-m-d-H-i-s') . '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Error exporting PDF: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengekspor PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Group data by komoditas dan distributor untuk PDF
     */
    private function groupDataForPdf($stokData)
    {
        $grouped = [];

        foreach ($stokData as $stok) {
            $periode = $stok->periode->nama_periode ?? '-';
            $komoditas = $stok->komoditas->nama_komoditas ?? '-';
            $distributor = $stok->distributor->nama_distributor ?? '-';

            if (!isset($grouped[$periode])) {
                $grouped[$periode] = [];
            }

            if (!isset($grouped[$periode][$komoditas])) {
                $grouped[$periode][$komoditas] = [];
            }

            if (!isset($grouped[$periode][$komoditas][$distributor])) {
                $grouped[$periode][$komoditas][$distributor] = [
                    'products' => [],
                    'subtotals' => []
                ];
            }

            $grouped[$periode][$komoditas][$distributor]['products'][] = [
                'nama_produk' => $stok->nama_produk,
                'harga' => $stok->harga,
                'satuan' => $stok->satuan,
                'stok_awal' => $stok->stok_awal,
                'pengadaan' => $stok->pengadaan,
                'jumlah' => $stok->stok_awal + $stok->pengadaan,
                'penyaluran' => $stok->penyaluran,
                'stok_akhir' => ($stok->stok_awal + $stok->pengadaan) - $stok->penyaluran,
            ];
        }

        // Hitung subtotal per distributor & komoditas
        foreach ($grouped as $periode => &$komoditasData) {
            foreach ($komoditasData as $komoditas => &$distributors) {
                $komoditasSubtotals = [];

                foreach ($distributors as $distributor => &$data) {
                    $distributorSubtotals = [];

                    foreach ($data['products'] as $product) {
                        $satuan = $product['satuan'] ?? '-';

                        if (!isset($distributorSubtotals[$satuan])) {
                            $distributorSubtotals[$satuan] = [
                                'stok_awal' => 0,
                                'pengadaan' => 0,
                                'jumlah' => 0,
                                'penyaluran' => 0,
                                'stok_akhir' => 0
                            ];
                        }

                        $distributorSubtotals[$satuan]['stok_awal'] += $product['stok_awal'];
                        $distributorSubtotals[$satuan]['pengadaan'] += $product['pengadaan'];
                        $distributorSubtotals[$satuan]['jumlah'] += $product['jumlah'];
                        $distributorSubtotals[$satuan]['penyaluran'] += $product['penyaluran'];
                        $distributorSubtotals[$satuan]['stok_akhir'] += $product['stok_akhir'];

                        // subtotal komoditas
                        if (!isset($komoditasSubtotals[$satuan])) {
                            $komoditasSubtotals[$satuan] = [
                                'stok_awal' => 0,
                                'pengadaan' => 0,
                                'jumlah' => 0,
                                'penyaluran' => 0,
                                'stok_akhir' => 0
                            ];
                        }

                        $komoditasSubtotals[$satuan]['stok_awal'] += $product['stok_awal'];
                        $komoditasSubtotals[$satuan]['pengadaan'] += $product['pengadaan'];
                        $komoditasSubtotals[$satuan]['jumlah'] += $product['jumlah'];
                        $komoditasSubtotals[$satuan]['penyaluran'] += $product['penyaluran'];
                        $komoditasSubtotals[$satuan]['stok_akhir'] += $product['stok_akhir'];
                    }

                    $data['subtotals'] = $distributorSubtotals;
                }

                $distributors['komoditas_subtotals'] = $komoditasSubtotals;
            }
        }

        return $grouped;
    }


    /**
     * Calculate grand totals per satuan
     */
    private function calculateGrandTotals($stokData)
    {
        $grandTotals = [];

        foreach ($stokData as $stok) {
            $satuan = $stok->satuan ?? '-';

            if (!isset($grandTotals[$satuan])) {
                $grandTotals[$satuan] = [
                    'stok_awal' => 0,
                    'pengadaan' => 0,
                    'jumlah' => 0,
                    'penyaluran' => 0,
                    'stok_akhir' => 0
                ];
            }

            $jumlah = $stok->stok_awal + $stok->pengadaan;
            $stokAkhir = $jumlah - $stok->penyaluran;

            $grandTotals[$satuan]['stok_awal'] += $stok->stok_awal;
            $grandTotals[$satuan]['pengadaan'] += $stok->pengadaan;
            $grandTotals[$satuan]['jumlah'] += $jumlah;
            $grandTotals[$satuan]['penyaluran'] += $stok->penyaluran;
            $grandTotals[$satuan]['stok_akhir'] += $stokAkhir;
        }

        return $grandTotals;
    }

    /**
     * Format totals untuk display (helper function untuk view)
     */
    public static function formatTotals($totals)
    {
        if (empty($totals)) {
            return '0';
        }

        $formatted = [];
        foreach ($totals as $satuan => $nilai) {
            $formatted[] = number_format($nilai, 0, ',', '.') . ' ' . $satuan;
        }

        return implode(' + ', $formatted);
    }
}
