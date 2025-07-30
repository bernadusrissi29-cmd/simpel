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
        // Hanya untuk menampilkan halaman index
        return view('admin.kbli.index');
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

    public function getData(Request $request)
    {
        try {
            $query = Kbli::with(['perusahaan' => function ($q) {
                $q->select('id', 'nama_perusahaan');
            }])->select('id', 'kode_kbli', 'judul_kbli');

            // Search
            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('judul_kbli', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('kode_kbli', 'LIKE', '%' . $request->search . '%');
                });
            }

            // Sorting
            $sortBy = in_array($request->sort_by, ['kode_kbli', 'judul_kbli']) ? $request->sort_by : 'kode_kbli';
            $sortDirection = in_array($request->sort_direction, ['asc', 'desc']) ? $request->sort_direction : 'asc';

            $query->orderBy($sortBy, $sortDirection);

            // Pagination
            $perPage = in_array($request->per_page, [10, 25, 50, 100]) ? $request->per_page : 10;
            $data = $query->paginate($perPage);

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('Error in getData: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat memuat data'], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kbli' => 'required|string|max:20',
            'judul_kbli' => 'required|string|max:255',
        ]);

        try {
            Kbli::create($request->only(['kode_kbli', 'judul_kbli']));
            return response()->json(['success' => true, 'message' => 'Data berhasil ditambahkan']);
        } catch (\Exception $e) {
            Log::error('Error in store: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menambahkan data'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_kbli' => 'required|string|max:20',
            'judul_kbli' => 'required|string|max:255',
        ]);

        try {
            $kbli = Kbli::findOrFail($id);
            $kbli->update($request->only(['kode_kbli', 'judul_kbli']));
            return response()->json(['success' => true, 'message' => 'Data berhasil diupdate']);
        } catch (\Exception $e) {
            Log::error('Error in update: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengupdate data'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $kbli = Kbli::findOrFail($id);
            $kbli->perusahaan()->detach(); // Remove relationships first
            $kbli->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        } catch (\Exception $e) {
            Log::error('Error in destroy: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $query = Kbli::with('perusahaan');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul_kbli', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('kode_kbli', 'LIKE', '%' . $request->search . '%');
            });
        }

        $data = $query->get();

        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings {
            private $data;
            public function __construct($data)
            {
                $this->data = $data;
            }

            public function array(): array
            {
                return $this->data->map(function ($item) {
                    return [
                        $item->kode_kbli,
                        $item->judul_kbli,
                        $item->perusahaan->pluck('nama_perusahaan')->implode(', ')
                    ];
                })->toArray();
            }

            public function headings(): array
            {
                return ['Kode KBLI', 'Judul KBLI', 'Perusahaan Terkait'];
            }
        }, 'data_kbli_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Kbli::with('perusahaan');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul_kbli', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('kode_kbli', 'LIKE', '%' . $request->search . '%');
            });
        }

        $data = $query->get();

        $pdf = PDF::loadView('admin.kbli-pdf-export', compact('data'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('data_kbli_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    // Method untuk mendapatkan semua KBLI untuk dropdown/select
    public function getAll()
    {
        try {
            $kbli = Kbli::select('id', 'kode_kbli', 'judul_kbli')->orderBy('kode_kbli')->get();
            return response()->json($kbli);
        } catch (\Exception $e) {
            Log::error('Error in getAll: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat memuat data'], 500);
        }
    }
}
