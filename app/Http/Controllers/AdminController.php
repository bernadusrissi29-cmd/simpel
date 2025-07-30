<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kbli;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function index()
    {

        // $perusahaanUnik = DB::table('perusahaan')
        //     ->select(DB::raw('LOWER(TRIM(nama_perusahaan)) as nama_normal'))
        //     ->distinct()
        //     ->get();

        // $totalPerusahaan = $perusahaanUnik->count();
        $totalPerusahaan = Perusahaan::pluck('nama_perusahaan')->map(function ($item) {
            return strtolower(trim($item));
        })->unique()->count();

        // $totalPerusahaan = Perusahaan::count();
        $currentYear = Carbon::now()->year;
        $kbliTerdaftar = Kbli::count();
        $kbliTerdaftarTahunIni = DB::table('kbli')
            ->join('perusahaan', 'kbli.id_perusahaan', '=', 'perusahaan.id')
            ->whereYear('perusahaan.tanggal_terbit_oss', $currentYear)
            ->count();
        $perusahaanTahunIni = Perusahaan::whereYear('tanggal_terbit_oss', $currentYear)->count();
        return view('admin.perusahaan.index', [
            'totalPerusahaan' => $totalPerusahaan,
            'kbliTerdaftar' => $kbliTerdaftar,
            'kbliTahunIni' => $kbliTerdaftarTahunIni,
            'perusahaanTahunIni' => $perusahaanTahunIni
        ]);
    }

    public function getData(Request $request)
    {
        try {
            $query = DB::table('perusahaan')
                ->leftJoin('kbli', 'perusahaan.id', '=', 'kbli.id_perusahaan')
                ->select(
                    'perusahaan.id',
                    'perusahaan.nama_perusahaan',
                    'perusahaan.alamat_usaha',
                    'perusahaan.nib',
                    'perusahaan.no_telp',
                    'perusahaan.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                    'kbli.kode_kbli',
                    'kbli.id as id_kbli'
                );

            // Search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.nib', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.tanggal_terbit_oss', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // filter by years
            if ($request->has('years') && !empty($request->years)) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(perusahaan.tanggal_terbit_oss)'), $years);
            }

            // Sorting
            $allowedSorts = [
                'perusahaan.nama_perusahaan',
                'perusahaan.alamat_usaha',
                'perusahaan.nib',
                'perusahaan.no_telp',
                'perusahaan.tanggal_terbit_oss',
                'kbli.judul_kbli'
            ];

            $sortBy = $request->get('sort_by', 'perusahaan.nama_perusahaan');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts) && in_array($sortDirection, ['asc', 'desc'])) {
                $query->orderBy($sortBy, $sortDirection);
            }

            // Pagination
            $perPage = $request->get('per_page', 10);
            $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

            $data = $query->paginate($perPage);

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('Error in getData: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat memuat data'], 500);
        }
    }

    public function options()
    {
        $perusahaan = Perusahaan::select('id', 'nama_perusahaan')->get();
        return response()->json($perusahaan);
    }

    public function searchPerusahaan(Request $request)
    {
        $query = $request->get('q', '');

        $results = Perusahaan::select('id', 'nama_perusahaan')
            ->where('nama_perusahaan', 'like', "%$query%")
            ->orderBy('nama_perusahaan')
            ->limit(20)
            ->get();

        return response()->json($results);
    }



    public function show($id)
    {
        try {
            $perusahaan = Perusahaan::with('kbli')->findOrFail($id);
            return response()->json($perusahaan);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }


    public function create()
    {
        return view('admin.perusahaan.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_perusahaan' => 'required|string|max:255',
                'alamat_usaha' => 'required|string|max:1000',
                'nib' => 'required|string|max:50|unique:perusahaan,nib',
                'no_telp' => 'nullable|string|max:20',
                'tanggal_terbit_oss' => 'required|date',
                'kbli_data' => 'required|string'
            ]);

            // Decode KBLI data
            $kbliData = json_decode($request->kbli_data, true);

            if (!$kbliData || empty($kbliData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data KBLI harus diisi minimal satu'
                ], 422);
            }

            DB::transaction(function () use ($request, $kbliData) {
                // Create perusahaan
                $perusahaan = Perusahaan::create([
                    'nama_perusahaan' => $request->nama_perusahaan,
                    'alamat_usaha' => $request->alamat_usaha,
                    'nib' => $request->nib,
                    'no_telp' => $request->no_telp,
                    'tanggal_terbit_oss' => $request->tanggal_terbit_oss
                ]);

                // Create multiple KBLI entries
                foreach ($kbliData as $judulKbli) {
                    if (!empty(trim($judulKbli))) {
                        Kbli::create([
                            'id_perusahaan' => $perusahaan->id,
                            'judul_kbli' => trim($judulKbli),
                        ]);
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Data perusahaan berhasil ditambahkan'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error in store: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data'
            ], 500);
        }
    }

    public function edit($id)
    {
        return view('admin.perusahaan.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        try {
            $perusahaan = Perusahaan::findOrFail($id);

            // Validasi dengan pengecualian untuk NIB yang sama
            $request->validate([
                'nama_perusahaan' => 'required|string|max:255',
                'alamat_usaha' => 'required|string|max:1000',
                'nib' => 'required|string|max:50',
                'no_telp' => 'nullable|string|max:20',
                'tanggal_terbit_oss' => 'required|date',
                'kbli_data' => 'required|string'
            ]);

            // Decode KBLI data
            $kbliData = json_decode($request->kbli_data, true);

            if (!$kbliData || empty($kbliData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data KBLI harus diisi minimal satu'
                ], 422);
            }

            DB::transaction(function () use ($request, $perusahaan, $kbliData) {
                // Update perusahaan data
                $perusahaan->update([
                    'nama_perusahaan' => $request->nama_perusahaan,
                    'alamat_usaha' => $request->alamat_usaha,
                    'nib' => $request->nib,
                    'no_telp' => $request->no_telp,
                    'tanggal_terbit_oss' => $request->tanggal_terbit_oss
                ]);

                // Get existing KBLI IDs
                $existingKbliIds = $perusahaan->kbli->pluck('id')->toArray();
                $submittedKbliIds = [];

                // Process KBLI data

                foreach ($kbliData as $judul_kbli) {
                    $judul_kbli = trim($judul_kbli);
                    if (!empty($judul_kbli)) {
                        Kbli::create([
                            'id_perusahaan' => $perusahaan->id,
                            'judul_kbli' => $judul_kbli
                        ]);
                    }
                }

                // Delete KBLI items that were removed
                $kbliToDelete = array_diff($existingKbliIds, $submittedKbliIds);
                if (!empty($kbliToDelete)) {
                    Kbli::whereIn('id', $kbliToDelete)
                        ->where('id_perusahaan', $perusahaan->id)
                        ->delete();
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Data perusahaan berhasil diperbarui'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error in update: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $kbli = Kbli::findOrFail($id);

            DB::transaction(function () use ($kbli) {
                // Delete related KBLI first
                Kbli::where('id', $kbli->id)->delete();
            });

            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        } catch (\Exception $e) {
            Log::error('Error in destroy: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data'], 500);
        }
    }

    public function getYears()
    {
        try {
            $years = DB::table('perusahaan')
                ->selectRaw('YEAR(tanggal_terbit_oss) as year')
                ->whereYear('tanggal_terbit_oss', '>=', 2018)
                ->distinct()
                ->orderBy('year', 'desc')
                ->pluck('year');

            return response()->json($years);
        } catch (\Exception $e) {
            Log::error('Error in getYears: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat memuat data tahun'], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        try {
            $query = DB::table('perusahaan')
                ->leftJoin('kbli', 'perusahaan.id', '=', 'kbli.id_perusahaan')
                ->select(
                    'perusahaan.nama_perusahaan',
                    'perusahaan.alamat_usaha',
                    'perusahaan.nib',
                    'perusahaan.no_telp',
                    'perusahaan.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                );

            // Apply same filters as getData method
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.nib', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.tanggal_terbit_oss', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%");
                });
            }

            $data = $query->orderBy('perusahaan.nama_perusahaan')->get()->toArray();

            return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings {
                private $data;

                public function __construct($data)
                {
                    $this->data = $data;
                }

                public function array(): array
                {
                    return array_map(function ($item) {
                        return [
                            $item->nama_perusahaan,
                            $item->alamat_usaha,
                            $item->nib,
                            $item->no_telp ?: '-',
                            $item->judul_kbli,
                            $item->tanggal_terbit_oss ? date('d/m/Y', strtotime($item->tanggal_terbit_oss)) : '-'
                        ];
                    }, $this->data);
                }

                public function headings(): array
                {
                    return [
                        'Nama Perusahaan',
                        'Alamat Usaha',
                        'NIB',
                        'No Telepon',
                        'Judul KBLI',
                        'Tanggal Terbit OSS'
                    ];
                }
            }, 'data_perusahaan_' . date('Y-m-d_H-i-s') . '.xlsx');
        } catch (\Exception $e) {
            Log::error('Error in exportExcel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data Excel');
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $query = DB::table('perusahaan')
                ->leftJoin('kbli', 'perusahaan.id', '=', 'kbli.id_perusahaan')
                ->select(
                    'perusahaan.nama_perusahaan',
                    'perusahaan.alamat_usaha',
                    'perusahaan.nib',
                    'perusahaan.no_telp',
                    'perusahaan.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                );
            // search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.nib', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.tanggal_terbit_oss', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%");
                });
            }

            // filter by years
            if ($request->has('years') && !empty($request->years)) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(perusahaan.tanggal_terbit_oss)'), $years);
            }

            // Sorting
            $allowedSorts = [
                'perusahaan.nama_perusahaan',
                'perusahaan.alamat_usaha',
                'perusahaan.nib',
                'perusahaan.no_telp',
                'perusahaan.tanggal_terbit_oss',
                'kbli.judul_kbli'
            ];

            // sort
            $sortBy = $request->get('sort_by', 'perusahaan.nama_perusahaan');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts) && in_array($sortDirection, ['asc', 'desc'])) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $data = $query->get();

            $total_perusahaan = $data->pluck('nama_perusahaan')->map(function ($item) {
                return strtolower(trim($item));
            })->unique()->count();

            $pdf = PDF::loadView('admin.pdf-export', compact('data', 'total_perusahaan'));
            $pdf->setPaper('a4')->setOrientation('landscape');

            return $pdf->download('perusahaan_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error in exportPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data PDF');
        }
    }
}
