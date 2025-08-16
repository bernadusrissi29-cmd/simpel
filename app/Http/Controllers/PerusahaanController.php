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

class PerusahaanController extends Controller
{
    public function index()
    {
        $perusahaan = Perusahaan::all();
        $totalPerusahaan = Perusahaan::pluck('nib')->map(function ($item) {
            return strtolower(trim($item));
        })->unique()->count();
        $perusahaanKbliTerbanyak = Perusahaan::withCount('kblis')->orderBy('kblis_count', 'desc')->first();

        // $totalPerusahaan = Perusahaan::count();
        $currentYear = Carbon::now()->year;
        $perusahaanTahunIni = Perusahaan::whereYear('tanggal_terbit_oss', $currentYear)->count();

        $stats = [
            [
                'label' => 'Total Perusahaan',
                'value' => number_format($totalPerusahaan),
                'color' => 'text-blue-600',
            ],
            [
                'label' => 'Perusahaan Tahun Ini',
                'value' => number_format($perusahaanTahunIni),
                'color' => 'text-blue-600',
            ],
        ];

        return view('admin.perusahaan.index', [
            'perusahaan' => $perusahaan,
            'stats' => $stats,
        ]);
    }

    public function getData(Request $request)
    {
        try {
            // Mulai Query
            $query = Perusahaan::withCount('kblis');

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('nib', 'LIKE', "%{$search}%")
                        ->orWhere('alamat_usaha', 'LIKE', "%{$search}%");
                });
            }

            // filter by years
            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(tanggal_terbit_oss)'), $years);
            }

            // Sorting
            $sortBy = in_array($request->sort_by, ['nama_perusahaan', 'kblis_count', 'tanggal_terbit_oss'])
                ? $request->sort_by
                : 'nama_perusahaan';

            $sortDirection = in_array($request->sort_direction, ['asc', 'desc'])
                ? $request->sort_direction
                : 'asc';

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
    public function getYears()
    {
        try {
            $startYear = 2018;
            $currentYear = now()->year;

            $years = range($startYear, $currentYear);

            return response()->json($years);
        } catch (\Exception $e) {
            Log::error('Error in getYears: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat memuat data tahun'], 500);
        }
    }

    public function show($id)
    {
        try {
            $perusahaan = Perusahaan::withCount('kblis')->findOrFail($id);
            return response()->json($perusahaan);
        } catch (\Exception $e) {
            Log::error('Error in show: ' . $e->getMessage());
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_usaha' => 'required|string',
            'nib' => 'required|string|max:50|unique:perusahaan,nib',
            'tanggal_terbit_oss' => 'required|date',
            'no_telp' => 'numeric',
        ]);

        DB::beginTransaction();
        try {
            $perusahaan = Perusahaan::create($request->only([
                'nama_perusahaan',
                'alamat_usaha',
                'nib',
                'tanggal_terbit_oss',
                'no_telp'
            ]));

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data berhasil ditambahkan']);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error in store: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menambahkan data'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_usaha' => 'required|string',
            'nib' => 'required|string|max:50|unique:perusahaan,nib,' . $id,
            'tanggal_terbit_oss' => 'required|date',
            'no_telp' => 'numeric',
        ]);

        DB::beginTransaction();
        try {
            $perusahaan = Perusahaan::findOrFail($id);
            $perusahaan->update($request->only([
                'nama_perusahaan',
                'alamat_usaha',
                'nib',
                'tanggal_terbit_oss',
                'no_telp',
            ]));

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data berhasil diupdate']);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error in update: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengupdate data'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $perusahaan = Perusahaan::findOrFail($id);
            $perusahaan->kblis()->detach(); // Remove relationships first
            $perusahaan->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        } catch (\Exception $e) {
            Log::error('Error in destroy: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $query = Perusahaan::withCount('kblis');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_perusahaan', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('nib', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('alamat_usaha', 'LIKE', '%' . $request->search . '%');
            });
        }

        $sortBy = in_array($request->sort_by, ['nama_perusahaan', 'kblis_count', 'tanggal_terbit_oss'])
            ? $request->sort_by
            : 'nama_perusahaan';

        $sortDirection = in_array($request->sort_direction, ['asc', 'desc'])
            ? $request->sort_direction
            : 'asc';

        $query->orderBy($sortBy, $sortDirection);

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
                        $item->alamat_usaha,
                        $item->nib,
                        $item->tanggal_terbit_oss->format('Y-m-d'),
                        $item->no_telp,
                        $item->kblis->count()
                    ];
                })->toArray();
            }

            public function headings(): array
            {
                return ['Nama Perusahaan', 'Alamat Usaha', 'NIB', 'Tanggal Terbit OSS', 'No.Telepon', 'Jumlah KBLI'];
            }
        }, 'data_perusahaan_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Perusahaan::withCount('kblis');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_perusahaan', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('nib', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('alamat_usaha', 'LIKE', '%' . $request->search . '%');
            });
        }

        $sortBy = in_array($request->sort_by, ['nama_perusahaan', 'kblis_count', 'tanggal_terbit_oss'])
            ? $request->sort_by
            : 'nama_perusahaan';

        $sortDirection = in_array($request->sort_direction, ['asc', 'desc'])
            ? $request->sort_direction
            : 'asc';

        $query->orderBy($sortBy, $sortDirection);

        $data = $query->get();

        $pdf = PDF::loadView('admin.export.perusahaan', compact('data'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('data_perusahaan_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }
}
