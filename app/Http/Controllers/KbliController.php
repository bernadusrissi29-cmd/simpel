<?php

namespace App\Http\Controllers;

use App\Models\Kbli;
use App\Models\Category;
use App\Models\Perusahaan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Validation\ValidationException;

class KbliController extends Controller
{
    public function index()
    {
        // Hanya untuk menampilkan halaman index
        $totalKbli = Kbli::count();
        $kategoriTop = Category::select('kategori.nama', DB::raw('COUNT(perusahaan_kbli.id) as total'))
            ->leftJoin('kbli', function ($join) {
                $join->on(DB::raw("LEFT(kbli.kode_kbli, 2)"), '=', 'kategori.kode_kategori');
            })
            ->leftJoin('perusahaan_kbli', 'perusahaan_kbli.kbli_id', '=', 'kbli.id')
            ->groupBy('kategori.nama')
            ->orderByDesc('total')
            ->first();

        $stats = [
            [
                'label' => 'Total KBLI',
                'value' => number_format($totalKbli),
                'color' => 'text-blue-600',
            ],
            [
                'label' => 'Kategori dengan KBLI Terbanyak',
                'value' => Str::headline($kategoriTop->nama) . ' - ' . number_format($kategoriTop->total) . 'x Dipakai',
                'color' => 'text-blue-600',
            ],
        ];
        return view('admin.kbli.index', compact('stats'));
    }

    public function show($id)
    {
        try {
            $kbli = Kbli::findOrFail($id);
            return response()->json($kbli);
        } catch (\Exception $e) {
            Log::error('Error in show: ' . $e->getMessage());
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }

    public function getData(Request $request)
    {
        try {
            $query = Kbli::query();
            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // filter by categories
            if ($request->filled('categories')) {
                $categories = explode(',', $request->categories);
                $query->where(function ($q) use ($categories) {
                    foreach ($categories as $category) {
                        $q->orWhere('kode_kbli', 'like', $category . '%');
                    }
                });
            }


            // Sorting
            $allowedSorts = [
                'kode_kbli',
                'judul_kbli'
            ];
            $sortBy = $request->get('sort_by', 'judul_kbli');
            $sortDirection = $request->get('sort_direction', default: 'asc');

            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $perPage = $request->get('per_page', 10);
            $data = $query->paginate(in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10);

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
            $kbli->perusahaans()->detach(); // Remove relationships first
            $kbli->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        } catch (\Exception $e) {
            Log::error('Error in destroy: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $query = Kbli::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul_kbli', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('kode_kbli', 'LIKE', '%' . $request->search . '%');
            });
        }

        // filter by categories
        if ($request->filled('categories')) {
            $categories = explode(',', $request->categories);
            $query->where(function ($q) use ($categories) {
                foreach ($categories as $category) {
                    $q->orWhere('kode_kbli', 'like', $category . '%');
                }
            });
        }

        // Sorting
        $allowedSorts = [
            'kode_kbli',
            'judul_kbli'
        ];
        $sortBy = $request->get('sort_by', 'judul_kbli');
        $sortDirection = $request->get('sort_direction', default: 'asc');

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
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
                        $item->judul_kbli
                    ];
                })->toArray();
            }

            public function headings(): array
            {
                return ['Kode KBLI', 'Judul KBLI'];
            }
        }, 'data_kbli_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Kbli::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul_kbli', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('kode_kbli', 'LIKE', '%' . $request->search . '%');
            });
        }

        // filter by categories
        if ($request->filled('categories')) {
            $categories = explode(',', $request->categories);
            $query->where(function ($q) use ($categories) {
                foreach ($categories as $category) {
                    $q->orWhere('kode_kbli', 'like', $category . '%');
                }
            });
        }

        // Sorting
        $allowedSorts = [
            'kode_kbli',
            'judul_kbli'
        ];
        $sortBy = $request->get('sort_by', 'kode_kbli');
        $sortDirection = $request->get('sort_direction', default: 'asc');

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $data = $query->get();

        $pdf = PDF::loadView('admin.export.kbli', compact('data'));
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

    public function getCategories()
    {
        try {
            $categories = DB::table('kategori')
                ->select('kode_kategori', 'nama')
                ->orderBy('kode_kategori', 'asc')
                ->pluck('kode_kategori', 'nama');

            return response()->json($categories);
        } catch (\Exception $e) {
            Log::error('Error in getCategories: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat memuat data kategori'], 500);
        }
    }
}
