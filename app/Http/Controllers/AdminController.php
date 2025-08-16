<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kbli;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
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

        // $perusahaanUnik = DB::table('perusahaan')
        //     ->select(DB::raw('LOWER(TRIM(nama_perusahaan)) as nama_normal'))
        //     ->distinct()
        //     ->get();

        // $totalPerusahaan = $perusahaanUnik->count();
        $totalPerusahaan = Perusahaan::pluck('nib')->map(function ($item) {
            return strtolower(trim($item));
        })->unique()->count();

        // $totalPerusahaan = Perusahaan::count();
        $currentYear = Carbon::now()->year;
        $kbliTerdaftar = Kbli::count();
        $kbliTerdaftarTahunIni = DB::table('perusahaan_kbli')
            ->join('perusahaan', 'perusahaan_kbli.perusahaan_id', '=', 'perusahaan.id')
            ->whereYear('perusahaan.tanggal_terbit_oss', $currentYear)
            ->count();
        $perusahaanTahunIni = DB::table('perusahaan')
            ->join('perusahaan_kbli', 'perusahaan.id', '=', 'perusahaan_kbli.perusahaan_id')
            ->whereYear('perusahaan.tanggal_terbit_oss', $currentYear)
            ->distinct()
            ->count('perusahaan.id');

        $stats = [
            [
                'label' => 'Total Perusahaan',
                'value' => number_format($totalPerusahaan),
                'color' => 'text-blue-600',
            ],
            [
                'label' => 'Perusahaan Tahun Ini',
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
            $query = DB::table('perusahaan')
                ->join('perusahaan_kbli', 'perusahaan.id', '=', 'perusahaan_kbli.perusahaan_id')
                ->leftjoin('kbli', 'perusahaan_kbli.kbli_id', '=', 'kbli.id')
                ->select(
                    'perusahaan.id',
                    'perusahaan.nama_perusahaan',
                    'perusahaan.alamat_usaha',
                    'perusahaan.nib',
                    'perusahaan.no_telp',
                    'perusahaan.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                    'kbli.kode_kbli',
                    'kbli.id as id_kbli',
                    'perusahaan_kbli.id as id_perusahaan_kbli'
                );

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(perusahaan.tanggal_terbit_oss)'), $years);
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
                'perusahaan.nama_perusahaan',
                'perusahaan.alamat_usaha',
                'perusahaan.tanggal_terbit_oss',
                'kbli.kode_kbli'
            ];
            $sortBy = $request->get('sort_by', 'perusahaan.nama_perusahaan');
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
            Log::info('=== SHOW PERUSAHAAN DEBUG ===');
            Log::info('Requested ID: ' . $id);

            $perusahaan = Perusahaan::with('kblis')->find($id);

            if (!$perusahaan) {
                Log::error('Perusahaan not found for show with ID: ' . $id);
                return response()->json([
                    'message' => 'Perusahaan tidak ditemukan'
                ], 404);
            }

            Log::info('Found Perusahaan: ' . $perusahaan->nama_perusahaan);
            Log::info('KBLI count: ' . $perusahaan->kblis->count());

            // Format response data
            $responseData = [
                'id' => $perusahaan->id,
                'nama_perusahaan' => $perusahaan->nama_perusahaan,
                'alamat_usaha' => $perusahaan->alamat_usaha,
                'nib' => $perusahaan->nib,
                'no_telp' => $perusahaan->no_telp,
                'tanggal_terbit_oss' => $perusahaan->tanggal_terbit_oss,
                'kblis' => $perusahaan->kblis->map(function ($kbli) {
                    return [
                        'id' => $kbli->id,
                        'kode_kbli' => $kbli->kode_kbli,
                        'judul_kbli' => $kbli->judul_kbli
                    ];
                }),
                // Untuk backward compatibility
                'kbli' => $perusahaan->kblis->map(function ($kbli) {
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
                'nama_perusahaan' => 'required|string|max:255',
                'alamat_usaha' => 'required|string|max:1000',
                'nib' => 'required|string|max:50|unique:perusahaan,nib',
                'no_telp' => 'nullable|string|max:20',
                'tanggal_terbit_oss' => 'required|date|before_or_equal:today',
                'kbli_ids' => 'required|array|min:1',
                'kbli_ids.*' => 'exists:kbli,id'
            ];

            // Custom validation messages
            $messages = [
                'nama_perusahaan.required' => 'Nama perusahaan wajib diisi',
                'nama_perusahaan.max' => 'Nama perusahaan maksimal 255 karakter',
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
                // Create perusahaan
                $perusahaan = Perusahaan::create([
                    'nama_perusahaan' => trim($validated['nama_perusahaan']),
                    'alamat_usaha' => trim($validated['alamat_usaha']),
                    'nib' => trim($validated['nib']),
                    'no_telp' => isset($validated['no_telp']) ? trim($validated['no_telp']) : null,
                    'tanggal_terbit_oss' => $validated['tanggal_terbit_oss']
                ]);

                // Attach KBLI relations (many-to-many)
                $perusahaan->kblis()->attach($validated['kbli_ids']);

                DB::commit();

                //Log successful creation
                Log::info('Perusahaan berhasil dibuat', [
                    'id' => $perusahaan->id,
                    'nama_perusahaan' => $perusahaan->nama_perusahaan,
                    'nib' => $perusahaan->nib
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Data perusahaan berhasil ditambahkan',
                    'data' => [
                        'id' => $perusahaan->id,
                        'nama_perusahaan' => $perusahaan->nama_perusahaan
                    ],
                    'redirect' => route('admin.perusahaan.index')
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error membuat perusahaan: ' . $e->getMessage(), [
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

    public function edit(Perusahaan $perusahaan)
    {
        $kbliOptions = Kbli::all();
        $selectedKbliIds = $perusahaan->kblis()->pluck('kbli.id')->toArray();
        $selectedKbliOptions = $perusahaan->kblis;

        return view('admin.data-usaha.edit', [
            'perusahaan' => $perusahaan,
            'kbliOptions' => $kbliOptions,
            'selectedKbliIds' => $selectedKbliIds,
            'selectedKbliOptions' => $selectedKbliOptions
        ]);
    }

    public function update(Request $request, Perusahaan $perusahaan)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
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
            Log::info('Perusahaan ID: ' . $perusahaan->id);
            Log::info('Perusahaan exists: ' . ($perusahaan->exists ? 'true' : 'false'));
            Log::info('KBLI IDs to sync: ' . json_encode($validated['kbli_ids']));
            Log::info('Current KBLI count: ' . $perusahaan->kblis()->count());

            // Verifikasi perusahaan ID tidak null
            if (!$perusahaan->id) {
                throw new \Exception('Perusahaan ID is null');
            }

            // Update perusahaan data
            $updated = $perusahaan->update([
                'nama_perusahaan' => $validated['nama_perusahaan'],
                'alamat_usaha' => $validated['alamat_usaha'],
                'nib' => $validated['nib'],
                'no_telp' => $validated['no_telp'],
                'tanggal_terbit_oss' => $validated['tanggal_terbit_oss']
            ]);

            Log::info('Perusahaan update result: ' . ($updated ? 'success' : 'failed'));

            // Metode alternatif: Manual delete dan insert
            DB::table('perusahaan_kbli')
                ->where('perusahaan_id', $perusahaan->id)
                ->delete();

            foreach ($validated['kbli_ids'] as $kbliId) {
                DB::table('perusahaan_kbli')->insert([
                    'perusahaan_id' => $perusahaan->id,
                    'kbli_id' => $kbliId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            Log::info('KBLI relationships updated successfully');

            DB::commit();

            return response()->json([
                'message' => 'Data perusahaan berhasil diperbarui',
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
                $relasi = DB::table('perusahaan_kbli')->where('id', $id)->first();

                if (!$relasi) {
                    throw new \Exception('Data tidak ditemukan.');
                }

                $perusahaanId = $relasi->perusahaan_id;

                // Hitung jumlah relasi perusahaan ini di tabel perusahaan_kbli
                $totalRelasi = DB::table('perusahaan_kbli')
                    ->where('perusahaan_id', $perusahaanId)
                    ->count();

                // Hapus data di tabel perusahaan_kbli
                DB::table('perusahaan_kbli')
                    ->where('id', $id)
                    ->delete();

                // Jika perusahaan ini hanya punya 1 relasi, hapus perusahaan juga
                if ($totalRelasi === 1) {
                    DB::table('perusahaan')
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
            // $years = DB::table('perusahaan')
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
            $query = DB::table('perusahaan')
                ->join('perusahaan_kbli', 'perusahaan.id', '=', 'perusahaan_kbli.perusahaan_id')
                ->leftJoin('kbli', 'perusahaan_kbli.kbli_id', '=', 'kbli.id')
                ->select(
                    'perusahaan.id',
                    'perusahaan.nama_perusahaan',
                    'perusahaan.alamat_usaha',
                    'perusahaan.nib',
                    'perusahaan.no_telp',
                    'perusahaan.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                    'kbli.kode_kbli',
                    'kbli.id as id_kbli',
                    'perusahaan_kbli.id as id_perusahaan_kbli'
                );

            // search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.tanggal_terbit_oss', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(perusahaan.tanggal_terbit_oss)'), $years);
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
                'perusahaan.nama_perusahaan',
                'perusahaan.alamat_usaha',
                'perusahaan.tanggal_terbit_oss',
                'kbli.kode_kbli'
            ];
            $sortBy = $request->get('sort_by', 'perusahaan.nama_perusahaan');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $data = $query->orderBy('perusahaan.nama_perusahaan')->get()->toArray();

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
                            $item->nama_perusahaan,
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
                        'Nama Perusahaan',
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


    public function exportPdf(Request $request)
    {
        try {
            $query = DB::table('perusahaan')
                ->join('perusahaan_kbli', 'perusahaan.id', '=', 'perusahaan_kbli.perusahaan_id')
                ->leftjoin('kbli', 'perusahaan_kbli.kbli_id', '=', 'kbli.id')
                ->select(
                    'perusahaan.id',
                    'perusahaan.nama_perusahaan',
                    'perusahaan.alamat_usaha',
                    'perusahaan.nib',
                    'perusahaan.no_telp',
                    'perusahaan.tanggal_terbit_oss',
                    'kbli.judul_kbli',
                    'kbli.kode_kbli',
                    'kbli.id as id_kbli',
                    'perusahaan_kbli.id as id_perusahaan_kbli'
                );

            // search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('perusahaan.nama_perusahaan', 'LIKE', "%{$search}%")
                        ->orWhere('perusahaan.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            // Filter by years
            if ($request->filled('years')) {
                $years = explode(',', $request->years);
                $query->whereIn(DB::raw('YEAR(perusahaan.tanggal_terbit_oss)'), $years);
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
                'perusahaan.nama_perusahaan',
                'perusahaan.alamat_usaha',
                'perusahaan.tanggal_terbit_oss',
                'kbli.kode_kbli'
            ];
            $sortBy = $request->get('sort_by', 'perusahaan.nama_perusahaan');
            $sortDirection = $request->get('sort_direction', 'asc');

            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortDirection);
            }

            $data = $query->get();

            $total_perusahaan = $data->pluck('nib')->unique()->count();

            $pdf = PDF::loadView('admin.export.data-usaha', compact('data', 'total_perusahaan'));
            $pdf->setPaper('a4')->setOrientation('landscape');

            return $pdf->download('data-perdagangan-' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error in exportPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengexport data PDF');
        }
    }
}
