<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExportPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function handle()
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

            // filter2 (search, years, categories) sama persis seperti sebelumnya
            if (!empty($this->filters['search'])) {
                $search = $this->filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('pelaku_usaha.nama_pelaku_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('pelaku_usaha.alamat_usaha', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.judul_kbli', 'LIKE', "%{$search}%")
                        ->orWhere('kbli.kode_kbli', 'LIKE', "{$search}%");
                });
            }

            if (!empty($this->filters['years'])) {
                $years = explode(',', $this->filters['years']);
                $query->whereIn(DB::raw('YEAR(pelaku_usaha.tanggal_terbit_oss)'), $years);
            }

            if (!empty($this->filters['categories'])) {
                $categories = explode(',', $this->filters['categories']);
                $query->where(function ($q) use ($categories) {
                    foreach ($categories as $category) {
                        $q->orWhere('kbli.kode_kbli', 'like', $category . '%');
                    }
                });
            }

            $data = $query->limit(2000)->get();
            $total_perusahaan = $data->pluck('nib')->unique()->count();

            $pdf = PDF::loadView('admin.export.data-usaha', compact('data', 'total_perusahaan'));
            $pdf->setPaper('a4')->setOrientation('landscape');

            $fileName = 'data-perdagangan-' . date('Y-m-d_H-i-s') . '.pdf';
            $filePath = 'exports/' . $fileName;

            Storage::put($filePath, $pdf->output());

            DB::table('export_histories')->insert([
                'file' => $filePath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal export PDF: " . $e->getMessage());
        }
    }
}
