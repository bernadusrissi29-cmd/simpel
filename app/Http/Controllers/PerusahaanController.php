<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kbli;
use App\Models\PelakuUsaha;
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
        $pelaku_usaha = PelakuUsaha::all();
        $totalPerusahaan = PelakuUsaha::pluck('nib')->map(function ($item) {
            return strtolower(trim($item));
        })->unique()->count();
        $perusahaanKbliTerbanyak = PelakuUsaha::withCount('kblis')->orderBy('kblis_count', 'desc')->first();

        // $totalPerusahaan = PelakuUsaha::count();
        $currentYear = Carbon::now()->year;
        $perusahaanTahunIni = PelakuUsaha::whereYear('tanggal_terbit_oss', $currentYear)->count();

        $stats = [
            [
                'label' => 'Total Pelaku Usaha',
                'value' => number_format($totalPerusahaan),
                'color' => 'text-blue-600',
            ],
            [
                'label' => 'Pelaku Usaha Tahun Ini',
                'value' => number_format($perusahaanTahunIni),
                'color' => 'text-blue-600',
            ],
        ];

        return view('admin.pelaku-usaha.index', [
            'pelaku_usaha' => $pelaku_usaha,
            'stats' => $stats,
        ]);
    }

    public function getData(Request $request)
    {
        try {
            // Mulai Query
            $query = PelakuUsaha::withCount('kblis');

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('nib', 'LIKE', "%{$search}%")
                        ->orWhere('alamat_usaha', 'LIKE', "%{$search}%");
                });
            }
            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(tanggal_terbit_oss)'), $years);
            }

            // Sorting
            $sortBy = in_array($request->sort_by, ['nama_pelaku_usaha', 'kblis_count', 'tanggal_terbit_oss'])
                ? $request->sort_by
                : 'nama_pelaku_usaha';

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
            $pelaku_usaha = PelakuUsaha::withCount('kblis')->findOrFail($id);
            return response()->json($pelaku_usaha);
        } catch (\Exception $e) {
            Log::error('Error in show: ' . $e->getMessage());
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelaku_usaha' => 'required|string|max:255',
            'alamat_usaha' => 'required|string',
            'nib' => 'required|string|max:50|unique:pelaku_usaha,nib',
            'tanggal_terbit_oss' => 'required|date',
            'no_telp' => 'numeric',
        ]);

        DB::beginTransaction();
        try {
            $pelaku_usaha = PelakuUsaha::create($request->only([
                'nama_pelaku_usaha',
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

    public function edit(PelakuUsaha $pelaku_usaha)
    {
        return view('admin.pelaku-usaha.edit', [
            'pelaku_usaha' => $pelaku_usaha,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelaku_usaha' => 'required|string|max:255',
            'alamat_usaha' => 'required|string',
            'nib' => 'required|string|max:50|unique:pelaku_usaha,nib,' . $id,
            'tanggal_terbit_oss' => 'required|date',
            'no_telp' => 'numeric',
        ]);

        DB::beginTransaction();
        try {
            $pelaku_usaha = PelakuUsaha::findOrFail($id);
            $pelaku_usaha->update($request->only([
                'nama_pelaku_usaha',
                'alamat_usaha',
                'nib',
                'tanggal_terbit_oss',
                'no_telp',
            ]));

            DB::commit();
            return response()->json([
                'message' => 'Data berhasil diperbarui',
                'redirect' => route('admin.pelaku-usaha.index')
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error in update: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengupdate data'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $pelaku_usaha = PelakuUsaha::findOrFail($id);
            $pelaku_usaha->kblis()->detach(); // Remove relationships first
            $pelaku_usaha->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        } catch (\Exception $e) {
            Log::error('Error in destroy: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $query = PelakuUsaha::withCount('kblis');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_pelaku_usaha', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('nib', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('alamat_usaha', 'LIKE', '%' . $request->search . '%');
            });
        }

        $sortBy = in_array($request->sort_by, ['nama_pelaku_usaha', 'kblis_count', 'tanggal_terbit_oss'])
            ? $request->sort_by
            : 'nama_pelaku_usaha';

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
                        $item->nama_pelaku_usaha,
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
                return ['Nama Pelaku Usaha', 'Alamat Usaha', 'NIB', 'Tanggal Terbit OSS', 'No.Telepon', 'Jumlah KBLI'];
            }
        }, 'data_perusahaan_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = PelakuUsaha::withCount('kblis');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_pelaku_usaha', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('nib', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('alamat_usaha', 'LIKE', '%' . $request->search . '%');
            });
        }

        $sortBy = in_array($request->sort_by, ['nama_pelaku_usaha', 'kblis_count', 'tanggal_terbit_oss'])
            ? $request->sort_by
            : 'nama_pelaku_usaha';

        $sortDirection = in_array($request->sort_direction, ['asc', 'desc'])
            ? $request->sort_direction
            : 'asc';

        $query->orderBy($sortBy, $sortDirection);

        $data = $query->get();

        $pdf = PDF::loadView('admin.export.pelaku_usaha', compact('data'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('data_perusahaan_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }
}
