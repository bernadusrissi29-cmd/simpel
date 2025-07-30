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
            $query = DB::table('kbli')
                ->join('perusahaan', 'kbli.id_perusahaan', '=', 'perusahaan.id')
                ->select(
                    'kbli.id',
                    'perusahaan.nama_perusahaan',
                    'kbli.judul_kbli',
                    'kbli.kode_kbli'
                );

            // Search
            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('kbli.judul_kbli', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('kbli.kode_kbli', 'LIKE', $request->search . '%');
                });
            }

            // Sorting
            $sortBy = in_array($request->sort_by, ['perusahaan.nama_perusahaan', 'kbli.judul_kbli']) ? $request->sort_by : 'perusahaan.nama_perusahaan';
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
            'id_perusahaan' => 'required|exists:perusahaan,id',
            'judul_kbli' => 'required|string|max:500',
        ]);

        Kbli::create($request->only(['id_perusahaan', 'judul_kbli']));

        return redirect()->route('admin.kbli')->with('success', 'Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_perusahaan' => 'required|exists:perusahaan,id',
            'judul_kbli' => 'required|string|max:500',
        ]);

        $kbli = Kbli::findOrFail($id);
        $kbli->update($request->only(['id_perusahaan', 'judul_kbli']));

        return redirect()->route('admin.kbli')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        try {
            Kbli::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        } catch (\Exception $e) {
            Log::error('Error in destroy: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $query = DB::table('kbli')
            ->join('perusahaan', 'kbli.id_perusahaan', '=', 'perusahaan.id')
            ->select('perusahaan.nama_perusahaan', 'kbli.judul_kbli');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('perusahaan.nama_perusahaan', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('kbli.judul_kbli', 'LIKE', '%' . $request->search . '%');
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
                        $item->nama_perusahaan,
                        $item->judul_kbli
                    ];
                })->toArray();
            }

            public function headings(): array
            {
                return ['Nama Perusahaan', 'Judul KBLI'];
            }
        }, 'data_kbli_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = DB::table('kbli')
            ->join('perusahaan', 'kbli.id_perusahaan', '=', 'perusahaan.id')
            ->select('perusahaan.nama_perusahaan', 'kbli.judul_kbli');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('perusahaan.nama_perusahaan', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('kbli.judul_kbli', 'LIKE', '%' . $request->search . '%');
            });
        }

        $data = $query->get();

        $pdf = PDF::loadView('admin.kbli-pdf-export', compact('data'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('data_kbli_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }
}
