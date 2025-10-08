<?php

namespace App\Http\Controllers;

use App\Models\PelakuUsaha;
use App\Models\Kbli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

class AdminController extends Controller
{
    public function index()
    {

        // $perusahaanUnik = DB::table('pelaku_usaha')
        //     ->select(DB::raw('LOWER(TRIM(nama_pelaku_usaha)) as nama_normal'))
        //     ->distinct()
        //     ->get();

        // $totalPerusahaan = $perusahaanUnik->count();
        $totalPerusahaan = PelakuUsaha::count();
        $kbliTerdaftar = Kbli::count();
        $perusahaanTahunIni = PelakuUsaha::whereYear('tanggal_terbit_oss', '2025')->count();
        return view('admin.pelaku_usaha.index', [
            'totalPerusahaan' => $totalPerusahaan,
            'kbliTerdaftar' => $kbliTerdaftar,
            'perusahaanTahunIni' => $perusahaanTahunIni
        ]);
    }

    public function getData(Request $request)
    {
        try {
            $query = DB::table('pelaku_usaha')
                ->leftJoin('kbli', 'pelaku_usaha.id', '=', 'kbli.id_perusahaan')
                ->select(
                    'pelaku_usaha.id',
                    'pelaku_usaha.nama_pelaku_usaha',
                    'pelaku_usaha.alamat_usaha',
                    'pelaku_usaha.nib',
                    'pelaku_usaha.no_telp',
                    'pelaku_usaha.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                );

            // Search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.nib', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.tanggal_terbit_oss', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%");
                });
            }

            // filter by years
            if ($request->has('years') && !empty($request->years)) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss)'), $years);
            }

            // Sorting
            $allowedSorts = [
                'pelaku_usaha.nama_pelaku_usaha',
                'pelaku_usaha.alamat_usaha',
                'pelaku_usaha.nib',
                'pelaku_usaha.no_telp',
                'pelaku_usaha.tanggal_terbit_oss',
                'kbli.judul_kbli'
            ];

            $sortBy = $request->get('sort_by', 'pelaku_usaha.nama_pelaku_usaha');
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
        $pelaku_usaha = PelakuUsaha::select('id', 'nama_pelaku_usaha')->get();
        return response()->json($pelaku_usaha);
    }

    public function searchPerusahaan(Request $request)
    {
        $query = $request->get('q', '');

        $results = PelakuUsaha::select('id', 'nama_pelaku_usaha')
            ->where('nama_pelaku_usaha', 'like', "%$query%")
            ->orderBy('nama_pelaku_usaha')
            ->limit(20)
            ->get();

        return response()->json($results);
    }



    public function show($id)
    {
        try {
            $pelaku_usaha = PelakuUsaha::with('kbli')->findOrFail($id);
            return response()->json($pelaku_usaha);
        } catch (\Exception $e) {
            Log::error('Error in show: ' . $e->getMessage());
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }


    public function create()
    {
        return view('admin.pelaku_usaha.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_pelaku_usaha' => 'required|string|max:255',
                'alamat_usaha' => 'required|string|max:1000',
                'nib' => 'required|string|max:50|unique:pelaku_usaha,nib',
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
                // Create pelaku_usaha
                $pelaku_usaha = PelakuUsaha::create([
                    'nama_pelaku_usaha' => $request->nama_pelaku_usaha,
                    'alamat_usaha' => $request->alamat_usaha,
                    'nib' => $request->nib,
                    'no_telp' => $request->no_telp,
                    'tanggal_terbit_oss' => $request->tanggal_terbit_oss
                ]);

                // Create multiple KBLI entries
                foreach ($kbliData as $judulKbli) {
                    if (!empty(trim($judulKbli))) {
                        Kbli::create([
                            'id_perusahaan' => $pelaku_usaha->id,
                            'judul_kbli' => trim($judulKbli),
                        ]);
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Data pelaku_usaha berhasil ditambahkan'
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
        return view('admin.pelaku_usaha.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'nama_pelaku_usaha' => 'required|string|max:255',
                'alamat_usaha' => 'required|string|max:1000',
                'nib' => 'required|string|max:50|unique:pelaku_usaha,nib,' . $id,
                'no_telp' => 'nullable|string|max:20',
                'judul_kbli' => 'required|string|max:500',
                'tanggal_terbit_oss' => 'required|date'
            ]);

            DB::transaction(function () use ($request, $id) {
                $pelaku_usaha = PelakuUsaha::findOrFail($id);
                $pelaku_usaha->update([
                    'nama_pelaku_usaha' => $request->nama_pelaku_usaha,
                    'alamat_usaha' => $request->alamat_usaha,
                    'nib' => $request->nib,
                    'no_telp' => $request->no_telp,
                    'tanggal_terbit_oss' => $request->tanggal_terbit_oss
                ]);

                $kbli = Kbli::where('id_perusahaan', $id)->first();
                if ($kbli) {
                    $kbli->update([
                        'judul_kbli' => $request->judul_kbli,
                    ]);
                } else {
                    // Create new KBLI if not exists
                    Kbli::create([
                        'id_perusahaan' => $id,
                        'judul_kbli' => $request->judul_kbli,
                    ]);
                }
            });

            return response()->json(['success' => true, 'message' => 'Data berhasil diupdate']);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error in update: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat mengupdate data'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $pelaku_usaha = PelakuUsaha::findOrFail($id);

            DB::transaction(function () use ($pelaku_usaha) {
                // Delete related KBLI first
                Kbli::where('id_perusahaan', $pelaku_usaha->id)->delete();
                // Then delete the pelaku_usaha
                $pelaku_usaha->delete();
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
            $years = DB::table('pelaku_usaha')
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
            $query = DB::table('pelaku_usaha')
                ->leftJoin('kbli', 'pelaku_usaha.id', '=', 'kbli.id_perusahaan')
                ->select(
                    'pelaku_usaha.nama_pelaku_usaha',
                    'pelaku_usaha.alamat_usaha',
                    'pelaku_usaha.nib',
                    'pelaku_usaha.no_telp',
                    'pelaku_usaha.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                );

            // Apply same filters as getData method
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.nib', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.tanggal_terbit_oss', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%");
                });
            }

            $data = $query->orderBy('pelaku_usaha.nama_pelaku_usaha')->get()->toArray();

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
                            $item->nama_pelaku_usaha,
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
                        'Nama Pelaku Usaha',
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
            $query = DB::table('pelaku_usaha')
                ->leftJoin('kbli', 'pelaku_usaha.id', '=', 'kbli.id_perusahaan')
                ->select(
                    'pelaku_usaha.nama_pelaku_usaha',
                    'pelaku_usaha.alamat_usaha',
                    'pelaku_usaha.nib',
                    'pelaku_usaha.no_telp',
                    'pelaku_usaha.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                );
            // search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.nib', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.tanggal_terbit_oss', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%");
                });
            }

            // filter by years
            if ($request->has('years') && !empty($request->years)) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss)'), $years);
            }

            // Sorting
            $allowedSorts = [
                'pelaku_usaha.nama_pelaku_usaha',
                'pelaku_usaha.alamat_usaha',
                'pelaku_usaha.nib',
                'pelaku_usaha.no_telp',
                'pelaku_usaha.tanggal_terbit_oss',
                'kbli.judul_kbli'
            ];

            // sort
            $sortBy = $request->get('sort_by', 'pelaku_usaha.nama_pelaku_usaha');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts) && in_array($sortDirection, ['asc', 'desc'])) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $data = $query->get();

            $pdf = PDF::loadView('admin.pdf-export', compact('data'));
            $pdf->setPaper('a4')->setOrientation('landscape');

            return $pdf->download('data_perusahaan_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error in exportPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data PDF');
        }
    }
}
