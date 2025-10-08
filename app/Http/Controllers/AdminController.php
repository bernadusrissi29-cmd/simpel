<?php

namespace App\Http\Controllers;

use ZipArchive;
use Carbon\Carbon;
use App\Models\Kbli;
use App\Models\PelakuUsaha;
use iio\libmergepdf\Merger;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use iio\libmergepdf\Driver\TcpdiDriver;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class AdminController extends Controller
{
    public function index()
    {

        // $perusahaanUnik = DB::table('pelaku_usaha')
        //     ->select(DB::raw('LOWER(TRIM(nama_pelaku_usaha)) as nama_normal'))
        //     ->distinct()
        //     ->get();

        // $totalPerusahaan = $perusahaanUnik->count();
        $totalPerusahaan = PelakuUsaha::pluck('nib')->map(function ($item) {
            return strtolower(trim($item));
        })->unique()->count();

        // $totalPerusahaan = PelakuUsaha::count();
        $currentYear = Carbon::now()->year;
        $kbliTerdaftar = Kbli::count();
        $kbliTerdaftarTahunIni = DB::table('data_usaha')
            ->join('pelaku_usaha', 'data_usaha.pelaku_usaha_id', '=', 'pelaku_usaha.id')
            ->whereYear('pelaku_usaha.tanggal_terbit_oss', $currentYear)
            ->count();
        $perusahaanTahunIni = DB::table('pelaku_usaha')
            ->join('data_usaha', 'pelaku_usaha.id', '=', 'data_usaha.pelaku_usaha_id')
            ->whereYear('pelaku_usaha.tanggal_terbit_oss', $currentYear)
            ->distinct()
            ->count('pelaku_usaha.id');

        $stats = [
            [
                'label' => 'Total Pelaku Usaha',
                'value' => number_format($totalPerusahaan),
                'color' => 'text-blue-600',
            ],
            [
                'label' => 'Pelaku Usaha Tahun Ini',
                'value' => number_format($perusahaanTahunIni),
                'color' => 'text-indigo-600',
            ],
            [
                'label' => 'KBLI Terdaftar',
                'value' => number_format($kbliTerdaftar),
                'color' => 'text-green-600',
            ],
        ];
        return view('admin.data-usaha.index', compact('stats'));
    }

    public function getData(Request $request)
    {
        try {
            $query = DB::table('pelaku_usaha')
                ->join('data_usaha', 'pelaku_usaha.id', '=', 'data_usaha.pelaku_usaha_id')
                ->leftjoin('kbli', 'data_usaha.kbli_id', '=', 'kbli.id')
                ->select(
                    'pelaku_usaha.id',
                    'pelaku_usaha.nama_pelaku_usaha',
                    'pelaku_usaha.alamat_usaha',
                    'pelaku_usaha.nib',
                    'pelaku_usaha.no_telp',
                    'pelaku_usaha.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                    'kbli.kode_kbli',
                    'kbli.id as id_kbli',
                    'data_usaha.id as id_perusahaan_kbli'
                );

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss)'), $years);
            }
            // filter by categories
            if ($request->filled('categories')) {
                $categories = explode(',', $request->categories);
                $query->where(function ($q) use ($categories) {
                    foreach ($categories as $category) {
                        $q->orWhere('kbli.kode_kbli', 'like', $category . '%');
                    }
                });
            }

            // Sorting
            $allowedSorts = [
                'pelaku_usaha.nama_pelaku_usaha',
                'pelaku_usaha.alamat_usaha',
                'pelaku_usaha.tanggal_terbit_oss',
                'kbli.kode_kbli'
            ];
            $sortBy = $request->get('sort_by', 'pelaku_usaha.nama_pelaku_usaha');
            $sortDirection = $request->get('sort_direction', 'asc');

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
            Log::info('=== SHOW PERUSAHAAN DEBUG ===');
            Log::info('Requested ID: ' . $id);

            $pelaku_usaha = PelakuUsaha::with('kblis')->find($id);

            if (!$pelaku_usaha) {
                Log::error('PelakuUsaha not found for show with ID: ' . $id);
                return response()->json([
                    'message' => 'PelakuUsaha tidak ditemukan'
                ], 404);
            }

            Log::info('Found PelakuUsaha: ' . $pelaku_usaha->nama_pelaku_usaha);
            Log::info('KBLI count: ' . $pelaku_usaha->kblis->count());

            // Format response data
            $responseData = [
                'id' => $pelaku_usaha->id,
                'nama_pelaku_usaha' => $pelaku_usaha->nama_pelaku_usaha,
                'alamat_usaha' => $pelaku_usaha->alamat_usaha,
                'nib' => $pelaku_usaha->nib,
                'no_telp' => $pelaku_usaha->no_telp,
                'tanggal_terbit_oss' => $pelaku_usaha->tanggal_terbit_oss,
                'kblis' => $pelaku_usaha->kblis->map(function ($kbli) {
                    return [
                        'id' => $kbli->id,
                        'kode_kbli' => $kbli->kode_kbli,
                        'judul_kbli' => $kbli->judul_kbli
                    ];
                }),
                // Untuk backward compatibility
                'kbli' => $pelaku_usaha->kblis->map(function ($kbli) {
                    return [
                        'id' => $kbli->id,
                        'kode_kbli' => $kbli->kode_kbli,
                        'judul_kbli' => $kbli->judul_kbli
                    ];
                })
            ];

            Log::info('Response data prepared successfully');

            return response()->json($responseData);
        } catch (\Exception $e) {
            Log::error('Error in show method: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }


    public function create()
    {
        $kbliOptions = Kbli::orderBy('kode_kbli')->get();
        return view('admin.data-usaha.create', compact('kbliOptions'));
    }

    public function store(Request $request)
    {
        try {
            // Validation rules
            $rules = [
                'nama_pelaku_usaha' => 'required|string|max:255',
                'alamat_usaha' => 'required|string|max:1000',
                'nib' => 'required|string|max:50|unique:pelaku_usaha,nib',
                'no_telp' => 'nullable|string|max:20',
                'tanggal_terbit_oss' => 'required|date|before_or_equal:today',
                'kbli_ids' => 'required|array|min:1',
                'kbli_ids.*' => 'exists:kbli,id'
            ];

            // Custom validation messages
            $messages = [
                'nama_pelaku_usaha.required' => 'Nama pelaku usaha wajib diisi',
                'nama_pelaku_usaha.max' => 'Nama pelaku usaha maksimal 255 karakter',
                'alamat_usaha.required' => 'Alamat usaha wajib diisi',
                'alamat_usaha.max' => 'Alamat usaha maksimal 1000 karakter',
                'nib.required' => 'NIB wajib diisi',
                'nib.unique' => 'NIB sudah terdaftar dalam sistem',
                'nib.max' => 'NIB maksimal 50 karakter',
                'no_telp.max' => 'Nomor telepon maksimal 20 karakter',
                'tanggal_terbit_oss.required' => 'Tanggal terbit OSS wajib diisi',
                'tanggal_terbit_oss.date' => 'Format tanggal tidak valid',
                'tanggal_terbit_oss.before_or_equal' => 'Tanggal terbit OSS tidak boleh lebih dari hari ini',
                'kbli_ids.required' => 'Minimal harus memilih satu KBLI',
                'kbli_ids.min' => 'Minimal harus memilih satu KBLI',
                'kbli_ids.*.exists' => 'KBLI yang dipilih tidak valid'
            ];

            $validated = $request->validate($rules, $messages);

            // Start database transaction
            DB::beginTransaction();

            try {
                // Create pelaku_usaha
                $pelaku_usaha = PelakuUsaha::create([
                    'nama_pelaku_usaha' => trim($validated['nama_pelaku_usaha']),
                    'alamat_usaha' => trim($validated['alamat_usaha']),
                    'nib' => trim($validated['nib']),
                    'no_telp' => isset($validated['no_telp']) ? trim($validated['no_telp']) : null,
                    'tanggal_terbit_oss' => $validated['tanggal_terbit_oss']
                ]);

                // Attach KBLI relations (many-to-many)
                $pelaku_usaha->kblis()->attach($validated['kbli_ids']);

                DB::commit();

                //Log successful creation
                Log::info('Pelaku Usaha berhasil dibuat', [
                    'id' => $pelaku_usaha->id,
                    'nama_pelaku_usaha' => $pelaku_usaha->nama_pelaku_usaha,
                    'nib' => $pelaku_usaha->nib
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Data pelaku usaha berhasil ditambahkan',
                    'data' => [
                        'id' => $pelaku_usaha->id,
                        'nama_pelaku_usaha' => $pelaku_usaha->nama_pelaku_usaha
                    ],
                    'redirect' => route('admin.pelaku-usaha.index')
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error membuat pelaku_usaha: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString(),
                    'request' => $request->all()
                ]);
                throw $e;
            }
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Server error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server. Silakan coba lagi.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function getKbliOptions(Request $request)
    {
        $search = $request->input('search');

        $kbliOptions = Kbli::when($search, function ($query) use ($search) {
            return $query->where('kode_kbli', 'like', "%{$search}%")
                ->orWhere('judul_kbli', 'like', "%{$search}%");
        })
            ->orderBy('kode_kbli')
            ->limit(50)
            ->get();

        return response()->json($kbliOptions);
    }

    public function edit(PelakuUsaha $pelaku_usaha)
    {
        $kbliOptions = Kbli::all();
        $selectedKbliIds = $pelaku_usaha->kblis()->pluck('kbli.id')->toArray();
        $selectedKbliOptions = $pelaku_usaha->kblis;

        return view('admin.data-usaha.edit', [
            'pelaku_usaha' => $pelaku_usaha,
            'kbliOptions' => $kbliOptions,
            'selectedKbliIds' => $selectedKbliIds,
            'selectedKbliOptions' => $selectedKbliOptions
        ]);
    }

    public function update(Request $request, PelakuUsaha $pelaku_usaha)
    {
        $validated = $request->validate([
            'nama_pelaku_usaha' => 'required|string|max:255',
            'alamat_usaha' => 'required|string',
            'nib' => 'required|string|max:50',
            'no_telp' => 'nullable|string|max:20',
            'tanggal_terbit_oss' => 'required|date',
            'kbli_ids' => 'required|array',
            'kbli_ids.*' => 'exists:kbli,id'
        ]);

        try {
            DB::beginTransaction();

            // Debug informasi
            Log::info('=== UPDATE PERUSAHAAN DEBUG ===');
            Log::info('PelakuUsaha ID: ' . $pelaku_usaha->id);
            Log::info('PelakuUsaha exists: ' . ($pelaku_usaha->exists ? 'true' : 'false'));
            Log::info('KBLI IDs to sync: ' . json_encode($validated['kbli_ids']));
            Log::info('Current KBLI count: ' . $pelaku_usaha->kblis()->count());

            // Verifikasi pelaku_usaha ID tidak null
            if (!$pelaku_usaha->id) {
                throw new \Exception('PelakuUsaha ID is null');
            }

            // Update pelaku_usaha data
            $updated = $pelaku_usaha->update([
                'nama_pelaku_usaha' => $validated['nama_pelaku_usaha'],
                'alamat_usaha' => $validated['alamat_usaha'],
                'nib' => $validated['nib'],
                'no_telp' => $validated['no_telp'],
                'tanggal_terbit_oss' => $validated['tanggal_terbit_oss']
            ]);

            Log::info('PelakuUsaha update result: ' . ($updated ? 'success' : 'failed'));

            // Metode alternatif: Manual delete dan insert
            DB::table('data_usaha')
                ->where('pelaku_usaha_id', $pelaku_usaha->id)
                ->delete();

            foreach ($validated['kbli_ids'] as $kbliId) {
                DB::table('data_usaha')->insert([
                    'pelaku_usaha_id' => $pelaku_usaha->id,
                    'kbli_id' => $kbliId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            Log::info('KBLI relationships updated successfully');

            DB::commit();

            return response()->json([
                'message' => 'Data pelaku_usaha berhasil diperbarui',
                'redirect' => route('admin.data-usaha.index')
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('=== UPDATE PERUSAHAAN ERROR ===');
            Log::error('Error: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile());
            Log::error('Line: ' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                // Cari data relasi yang mau dihapus
                $relasi = DB::table('data_usaha')->where('id', $id)->first();

                if (!$relasi) {
                    throw new \Exception('Data tidak ditemukan.');
                }

                $perusahaanId = $relasi->pelaku_usaha_id;

                // Hitung jumlah relasi pelaku_usaha ini di tabel data_usaha
                $totalRelasi = DB::table('data_usaha')
                    ->where('pelaku_usaha_id', $perusahaanId)
                    ->count();

                // Hapus data di tabel data_usaha
                DB::table('data_usaha')
                    ->where('id', $id)
                    ->delete();

                // Jika pelaku_usaha ini hanya punya 1 relasi, hapus pelaku_usaha juga
                if ($totalRelasi === 1) {
                    DB::table('pelaku_usaha')
                        ->where('id', $perusahaanId)
                        ->delete();
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            Log::error('Error in destroy: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data'
            ], 500);
        }
    }


    public function getYears()
    {
        try {
            // $years = DB::table('pelaku_usaha')
            //     ->selectRaw('YEAR(tanggal_terbit_oss) as year')
            //     ->whereYear('tanggal_terbit_oss', '>=', 2018)
            //     ->distinct()
            //     ->orderBy('year', 'desc')
            //     ->pluck('year');

            $startYear = 2018;
            $currentYear = now()->year;

            $years = range($startYear, $currentYear);

            return response()->json($years);
        } catch (\Exception $e) {
            Log::error('Error in getYears: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat memuat data tahun'], 500);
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

    public function exportExcel(Request $request)
    {
        try {
            $query = DB::table('pelaku_usaha')
                ->join('data_usaha', 'pelaku_usaha.id', '=', 'data_usaha.pelaku_usaha_id')
                ->leftJoin('kbli', 'data_usaha.kbli_id', '=', 'kbli.id')
                ->select(
                    'pelaku_usaha.id',
                    'pelaku_usaha.nama_pelaku_usaha',
                    'pelaku_usaha.alamat_usaha',
                    'pelaku_usaha.nib',
                    'pelaku_usaha.no_telp',
                    'pelaku_usaha.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                    'kbli.kode_kbli',
                    'kbli.id as id_kbli',
                    'data_usaha.id as id_perusahaan_kbli'
                );

            // search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.tanggal_terbit_oss', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss)'), $years);
            }

            // filter by categories
            if ($request->filled('categories')) {
                $categories = explode(',', $request->categories);
                $query->where(function ($q) use ($categories) {
                    foreach ($categories as $category) {
                        $q->orWhere('kbli.kode_kbli', 'like', $category . '%');
                    }
                });
            }

            // Sorting
            $allowedSorts = [
                'pelaku_usaha.nama_pelaku_usaha',
                'pelaku_usaha.alamat_usaha',
                'pelaku_usaha.tanggal_terbit_oss',
                'kbli.kode_kbli'
            ];
            $sortBy = $request->get('sort_by', 'pelaku_usaha.nama_pelaku_usaha');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $data = $query->orderBy('pelaku_usaha.nama_pelaku_usaha')->get()->toArray();

            return Excel::download(new class($data) implements
                \Maatwebsite\Excel\Concerns\FromArray,
                \Maatwebsite\Excel\Concerns\WithHeadings,
                \Maatwebsite\Excel\Concerns\WithStyles,
                WithColumnFormatting,
                ShouldAutoSize
            {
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
                            $item->kode_kbli . '-' . $item->judul_kbli,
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
                        'KBLI',
                        'Tanggal Terbit OSS'
                    ];
                }

                public function styles(Worksheet $sheet)
                {
                    // Heading style
                    $sheet->getStyle('1')->getFill()->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('E8E8E8');
                    $sheet->getStyle('1')->getFont()->setBold(true);

                    return [];
                }

                public function columnFormats(): array
                {
                    return [
                        'C' => NumberFormat::FORMAT_NUMBER, // kolom C = NIB
                    ];
                }
            }, 'data-perdagangan-' . date('Y-m-d_H-i-s') . '.xlsx');
        } catch (\Exception $e) {
            Log::error('Error in exportExcel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data Excel');
        }
    }

    // public function exportPdf(Request $request)
    // {
    //     try {
    //         $query = DB::table('pelaku_usaha')
    //             ->join('data_usaha', 'pelaku_usaha.id', '=', 'data_usaha.pelaku_usaha_id')
    //             ->leftjoin('kbli', 'data_usaha.kbli_id', '=', 'kbli.id')
    //             ->select(
    //                 'pelaku_usaha.id',
    //                 'pelaku_usaha.nama_pelaku_usaha',
    //                 'pelaku_usaha.alamat_usaha',
    //                 'pelaku_usaha.nib',
    //                 'pelaku_usaha.no_telp',
    //                 'pelaku_usaha.tanggal_terbit_oss',
    //                 'kbli.judul_kbli',
    //                 'kbli.kode_kbli',
    //                 'kbli.id as id_kbli',
    //                 'data_usaha.id as id_perusahaan_kbli'
    //             );

    //         // search
    //         if ($request->has('search') && !empty($request->search)) {
    //             $search = $request->search;
    //             $query->where(function ($q) use ($search) {
    //                 $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
    //                     ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
    //                     ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
    //                     ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
    //             });
    //         }

    //         // Filter by years
    //         if ($request->filled('years')) {
    //             $years = explode(',', $request->years);
    //             $query->whereIn(DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss)'), $years);
    //         }
    //         // filter by categories
    //         if ($request->filled('categories')) {
    //             $categories = explode(',', $request->categories);
    //             $query->where(function ($q) use ($categories) {
    //                 foreach ($categories as $category) {
    //                     $q->orWhere('kbli.kode_kbli', 'like', $category . '%');
    //                 }
    //             });
    //         }

    //         // Sorting
    //         $allowedSorts = [
    //             'pelaku_usaha.nama_pelaku_usaha',
    //             'pelaku_usaha.alamat_usaha',
    //             'pelaku_usaha.tanggal_terbit_oss',
    //             'kbli.kode_kbli'
    //         ];
    //         $sortBy = $request->get('sort_by', 'pelaku_usaha.nama_pelaku_usaha');
    //         $sortDirection = $request->get('sort_direction', 'asc');

    //         if (in_array($sortBy, $allowedSorts)) {
    //             $query->orderBy($sortBy, $sortDirection);
    //         }

    //         $data = collect();
    //         $query->chunk(1000, function ($chunk) use ($data) {
    //             $data->push(...$chunk);
    //         });

    //         $total_perusahaan = $data->pluck('nib')->unique()->count();

    //         $pdf = PDF::loadView('admin.export.data-usaha', compact('data', 'total_perusahaan'));
    //         $pdf->setPaper('a4', 'landscape')
    //             ->setOption('enable-local-file-access', true)
    //             ->setOption('no-outline', true)
    //             ->setOption('disable-smart-shrinking', true)
    //             ->setOption('javascript-delay', 500) // Kurangi delay
    //             ->setOption('load-error-handling', 'ignore')
    //             ->setOption('load-media-error-handling', 'ignore')
    //             ->setOption('page-size', 'A4')
    //             ->setOption('orientation', 'Landscape');

    //         return $pdf->download('data-perdagangan-' . date('Y-m-d_H-i-s') . '.pdf');
    //     } catch (\Exception $e) {
    //         Log::error('Error in exportPdf: ' . $e->getMessage());
    //         return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data PDF');
    //     }
    // }
    public function exportPdf(Request $request)
    {
        try {
            $query = DB::table('pelaku_usaha')
                ->join('data_usaha', 'pelaku_usaha.id', '=', 'data_usaha.pelaku_usaha_id')
                ->leftJoin('kbli', 'data_usaha.kbli_id', '=', 'kbli.id')
                ->select(
                    'pelaku_usaha.id',
                    'pelaku_usaha.nama_pelaku_usaha',
                    'pelaku_usaha.alamat_usaha',
                    'pelaku_usaha.nib',
                    'pelaku_usaha.no_telp',
                    'pelaku_usaha.tanggal_terbit_oss',
                    DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss) as tahun'),
                    'kbli.judul_kbli',
                    'kbli.kode_kbli',
                    'kbli.id as id_kbli',
                    'data_usaha.id as id_perusahaan_kbli'
                );

            // search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss)'), $years);
            }

            // filter by categories
            if ($request->filled('categories')) {
                $categories = explode(',', $request->categories);
                $query->where(function ($q) use ($categories) {
                    foreach ($categories as $category) {
                        $q->orWhere('kbli.kode_kbli', 'like', $category . '%');
                    }
                });
            }

            // Sorting
            $allowedSorts = [
                'pelaku_usaha.nama_pelaku_usaha',
                'pelaku_usaha.alamat_usaha',
                'pelaku_usaha.tanggal_terbit_oss',
                'kbli.kode_kbli'
            ];
            $sortBy = $request->get('sort_by', 'pelaku_usaha.nama_pelaku_usaha');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $data = $query->get();

            if ($data->count() === 0) {
                return redirect()->back()->with('error', 'Data tidak ditemukan untuk diexport.');
            }

            // === JIKA DATA KECIL (<5000) → langsung 1 PDF ===
            if ($data->count() < 5000) {
                $total_perusahaan = $data->pluck('nib')->unique()->count();

                $pdf = PDF::loadView('admin.export.data-usaha', [
                    'data' => $data,
                    'total_perusahaan' => $total_perusahaan
                ]);
                $pdf->setPaper('a4')->setOrientation('landscape');

                return $pdf->download('data-perdagangan-' . date('Y-m-d_H-i-s') . '.pdf');
            }

            // === JIKA DATA BESAR (>=5000) → SPLIT BY TAHUN ===
            $grouped = $data->groupBy('tahun');

            // folder temp
            $exportPath = storage_path('app/public/export-pdf');
            if (!file_exists($exportPath)) {
                mkdir($exportPath, 0777, true);
            }

            $fileList = [];
            foreach ($grouped as $tahun => $records) {
                $total_perusahaan = $records->pluck('nib')->unique()->count();

                $pdf = PDF::loadView('admin.export.data-usaha', [
                    'data' => $records,
                    'total_perusahaan' => $total_perusahaan,
                    'tahun' => $tahun
                ]);
                $pdf->setPaper('a4')->setOrientation('landscape');

                $fileName = "data-{$tahun}.pdf";
                $filePath = $exportPath . '/' . $fileName;

                $pdf->save($filePath);
                $fileList[] = $filePath;
            }

            // === BUAT ZIP ===
            $zipFileName = 'data-perdagangan-' . date('Y-m-d_H-i-s') . '.zip';
            $zipFilePath = storage_path('app/public/' . $zipFileName);

            $zip = new ZipArchive;
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                foreach ($fileList as $file) {
                    $zip->addFile($file, basename($file));
                }
                $zip->close();
            }

            // hapus pdf split biar hemat storage
            foreach ($fileList as $file) {
                unlink($file);
            }
            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            Log::error('Error in exportPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data PDF');
        }
    }

    public function exportPdfDom(Request $request)
    {
        try {
            $query = DB::table('pelaku_usaha')
                ->join('data_usaha', 'pelaku_usaha.id', '=', 'data_usaha.pelaku_usaha_id')
                ->leftJoin('kbli', 'data_usaha.kbli_id', '=', 'kbli.id')
                ->select(
                    'pelaku_usaha.id',
                    'pelaku_usaha.nama_pelaku_usaha',
                    'pelaku_usaha.alamat_usaha',
                    'pelaku_usaha.nib',
                    'pelaku_usaha.no_telp',
                    'pelaku_usaha.tanggal_terbit_oss',
                    DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss) as tahun'),
                    'kbli.judul_kbli',
                    'kbli.kode_kbli',
                    'kbli.id as id_kbli',
                    'data_usaha.id as id_perusahaan_kbli'
                );

            // search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss)'), $years);
            }

            // filter by categories
            if ($request->filled('categories')) {
                $categories = explode(',', $request->categories);
                $query->where(function ($q) use ($categories) {
                    foreach ($categories as $category) {
                        $q->orWhere('kbli.kode_kbli', 'like', $category . '%');
                    }
                });
            }

            // Sorting
            $allowedSorts = [
                'pelaku_usaha.nama_pelaku_usaha',
                'pelaku_usaha.alamat_usaha',
                'pelaku_usaha.tanggal_terbit_oss',
                'kbli.kode_kbli'
            ];
            $sortBy = $request->get('sort_by', 'pelaku_usaha.nama_pelaku_usaha');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $data = $query->get();

            if ($data->count() === 0) {
                return redirect()->back()->with('error', 'Data tidak ditemukan untuk diexport.');
            }

            // === JIKA DATA KECIL (<5000) → langsung 1 PDF ===
            if ($data->count() < 5000) {
                $total_perusahaan = $data->pluck('nib')->unique()->count();

                $pdf = DomPDF::loadView('admin.export.data-usaha', [
                    'data' => $data,
                    'total_perusahaan' => $total_perusahaan
                ])->setPaper('a4', 'landscape'); // DomPDF style

                return $pdf->download('data-perdagangan-' . date('Y-m-d_H-i-s') . '.pdf');
            }

            // === JIKA DATA BESAR (>=5000) → SPLIT BY TAHUN ===
            $grouped = $data->groupBy('tahun');

            // folder temp
            $exportPath = storage_path('app/public/export-pdf');
            if (!file_exists($exportPath)) {
                mkdir($exportPath, 0777, true);
            }

            $fileList = [];
            foreach ($grouped as $tahun => $records) {
                $total_perusahaan = $records->pluck('nib')->unique()->count();

                $pdf = DomPDF::loadView('admin.export.data-usaha', [
                    'data' => $records,
                    'total_perusahaan' => $total_perusahaan,
                    'tahun' => $tahun
                ])->setPaper('a4', 'landscape');

                $fileName = "data-{$tahun}.pdf";
                $filePath = $exportPath . '/' . $fileName;

                $pdf->save($filePath);
                $fileList[] = $filePath;
            }

            // === BUAT ZIP ===
            $zipFileName = 'data-perdagangan-' . date('Y-m-d_H-i-s') . '.zip';
            $zipFilePath = storage_path('app/public/' . $zipFileName);

            $zip = new ZipArchive;
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                foreach ($fileList as $file) {
                    $zip->addFile($file, basename($file));
                }
                $zip->close();
            }

            // hapus pdf split biar hemat storage
            foreach ($fileList as $file) {
                unlink($file);
            }

            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            Log::error('Error in exportPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data PDF');
        }
    }

    public function exportPdfJob(Request $request)
    {
        \App\Jobs\ExportPdfJob::dispatch($request->all());

        return back()->with('success', 'Export sedang diproses, silakan cek halaman riwayat export nanti.');
    }

    public function history()
    {
        $exports = DB::table('export_histories')
            ->orderBy('created_at', 'desc')
            ->limit(10) // misalnya hanya 10 terakhir
            ->get();

        return view('admin.export.history', compact('exports'));
    }


    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="template_import_usaha.xlsx"'
        ];

        // Create a simple template
        $templateData = [
            ['nama_perusahaan', 'alamat_usaha', 'nib', 'judul_kbli', 'tanggal_terbit_oss', 'nomor_telp'],
            ['Contoh Perusahaan', 'Jl. Contoh No. 123', '1234567890123', 'Perdagangan Besar Makanan', '2024-01-01', '081234567890']
        ];

        return response()->streamDownload(function () use ($templateData) {
            $file = fopen('php://output', 'w');
            foreach ($templateData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        }, 'template_import_usaha.xlsx', $headers);
    }
}
