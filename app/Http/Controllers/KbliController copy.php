<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Perusahaan;
use App\Models\Kbli;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

class KbliController extends Controller
{
    public function index()
    {

        // $totalPerusahaan = Perusahaan::count();
        // $kbliTerdaftar = Kbli::count();
        // $perusahaanTahunIni = Perusahaan::whereYear('tanggal_terbit_oss', '2025')->count();
        return view('kbli');
    }

    public function getData(Request $request)
    {
        try {
            $query = DB::table('kbli')
                ->leftJoin('perusahaan', 'kbli.id_perusahaan', '=', 'perusahaan.id')
                ->select(
                    'perusahaan.id',
                    'perusahaan.nama_perusahaan',
                    'kbli.judul_kbli',
                );

            // Search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%");
                });
            }

            // Sorting
            $allowedSorts = [
                'perusahaan.nama_perusahaan',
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

    public function show($id)
    {
        try {
            $kbli = Kbli::with('perusahaan')->findOrFail($id);
            return response()->json($kbli);
        } catch (\Exception $e) {
            Log::error('Error in show: ' . $e->getMessage());
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_perusahaan' => 'required',
                'judul_kbli' => 'required|string|max:500',
            ]);

            DB::transaction(function () use ($request) {
                Kbli::create([
                    'id_perusahaan' => $request->id_perusahaan,
                    'judul_kbli' => $request->judul_kbli,
                ]);
            });

            return response()->json(['success' => true, 'message' => 'Data berhasil ditambahkan']);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error in store: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan data'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'id_perusahaan' => 'required',
                'judul_kbli' => 'required|string|max:500',
            ]);

            DB::transaction(function () use ($request, $id) {

                $kbli = Kbli::where('id', $id)->first();
                if ($kbli) {
                    $kbli->update([
                        'judul_kbli' => $request->judul_kbli,
                    ]);
                } else {
                    // Create new KBLI if not exists
                    Kbli::create([
                        'id_perusahaan' => $request->id_perusahaan,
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
            $kbli = Kbli::findOrFail($id);

            DB::transaction(function () use ($kbli) {
                // Then delete the kbli
                $kbli->delete();
            });

            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        } catch (\Exception $e) {
            Log::error('Error in destroy: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data'], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        try {
            $query = DB::table('kbli')
                ->leftJoin('perusahaan', 'kbli.id_perusahaan', '=', 'perusahaan.id')
                ->select(
                    'perusahaan.nama_perusahaan',
                    'kbli.judul_kbli',
                );

            // Apply same filters as getData method
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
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
                            $item->judul_kbli,
                        ];
                    }, $this->data);
                }

                public function headings(): array
                {
                    return [
                        'Nama Perusahaan',
                        'Judul KBLI',
                    ];
                }
            }, 'data_kbli_' . date('Y-m-d_H-i-s') . '.xlsx');
        } catch (\Exception $e) {
            Log::error('Error in exportExcel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data Excel');
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $query = DB::table('kbli')
                ->leftJoin('perusahaan', 'kbli.id_perusahaan', '=', 'perusahaan.id')
                ->select(
                    'perusahaan.nama_perusahaan',
                    'kbli.judul_kbli',
                );
            // search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%");
                });
            }

            // Sorting
            $allowedSorts = [
                'perusahaan.nama_perusahaan',
                'kbli.judul_kbli'
            ];

            // sort
            $sortBy = $request->get('sort_by', 'perusahaan.nama_perusahaan');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts) && in_array($sortDirection, ['asc', 'desc'])) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $data = $query->get();

            $pdf = PDF::loadView('admin.pdf-export', compact('data'));
            $pdf->setPaper('a4')->setOrientation('landscape');

            return $pdf->download('data_kbli_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error in exportPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data PDF');
        }
    }
}
