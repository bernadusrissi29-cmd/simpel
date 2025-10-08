<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\Snappy\Facades\SnappyPdf as Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function rekapDistributor(Request $request)
    {
        $query = DB::table('stok')
            ->join('distributor', 'stok.id_distributor', '=', 'distributor.id_distributor')
            ->join('periode', 'stok.id_periode', '=', 'periode.id_periode')
            ->selectRaw('
                distributor.nama_distributor,
                distributor.alamat,
                distributor.kontak,
                SUM(stok.stok_awal) as total_stok_awal,
                SUM(stok.pengadaan) as total_pengadaan,
                SUM(stok.jumlah) as total_jumlah,
                SUM(stok.penyaluran) as total_penyaluran,
                SUM(stok.stok_akhir) as total_stok_akhir
            ')
            ->groupBy('distributor.id_distributor', 'distributor.nama_distributor', 'distributor.alamat', 'distributor.kontak');

        // Filter periode
        if ($request->filled('periode')) {
            $query->where('stok.id_periode', $request->periode);
        }

        $rekapDistributor = $query->orderBy('total_penyaluran', 'desc')->get();

        // Data untuk filter
        $periodes = DB::table('periode')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('laporan.rekap-distributor', compact('rekapDistributor', 'periodes'));
    }

    public function rekapKategori(Request $request)
    {
        $query = DB::table('stok')
            ->join('komoditas', 'stok.id_komoditas', '=', 'komoditas.id_komoditas')
            ->join('kategori', 'komoditas.id_kategori', '=', 'kategori.id_kategori')
            ->join('periode', 'stok.id_periode', '=', 'periode.id_periode')
            ->selectRaw('
                kategori.nama_kategori,
                SUM(stok.stok_awal) as total_stok_awal,
                SUM(stok.pengadaan) as total_pengadaan,
                SUM(stok.jumlah) as total_jumlah,
                SUM(stok.penyaluran) as total_penyaluran,
                SUM(stok.stok_akhir) as total_stok_akhir
            ')
            ->groupBy('kategori.id_kategori', 'kategori.nama_kategori');

        // Filter periode
        if ($request->filled('periode')) {
            $query->where('stok.id_periode', $request->periode);
        }

        $rekapKategori = $query->orderBy('total_stok_akhir', 'desc')->get();

        // Detail distributor per kategori
        $detailKategori = [];
        foreach ($rekapKategori as $kategori) {
            $distributors = DB::table('stok')
                ->join('komoditas', 'stok.id_komoditas', '=', 'komoditas.id_komoditas')
                ->join('kategori', 'komoditas.id_kategori', '=', 'kategori.id_kategori')
                ->join('distributor', 'stok.id_distributor', '=', 'distributor.id_distributor')
                ->join('periode', 'stok.id_periode', '=', 'periode.id_periode')
                ->selectRaw('
                    distributor.nama_distributor,
                    SUM(stok.stok_akhir) as stok_akhir
                ')
                ->where('kategori.nama_kategori', $kategori->nama_kategori)
                ->when($request->filled('periode'), function ($q) use ($request) {
                    return $q->where('stok.id_periode', $request->periode);
                })
                ->groupBy('distributor.id_distributor', 'distributor.nama_distributor')
                ->having('stok_akhir', '>', 0)
                ->orderBy('stok_akhir', 'desc')
                ->get();

            $detailKategori[$kategori->nama_kategori] = $distributors;
        }

        // Data untuk filter
        $periodes = DB::table('periode')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('laporan.rekap-kategori', compact('rekapKategori', 'detailKategori', 'periodes'));
    }

    public function exportExcelDistributor(Request $request)
    {
        $query = DB::table('stok')
            ->join('distributor', 'stok.id_distributor', '=', 'distributor.id_distributor')
            ->join('periode', 'stok.id_periode', '=', 'periode.id_periode')
            ->selectRaw('
                distributor.nama_distributor,
                distributor.alamat,
                distributor.kontak,
                SUM(stok.stok_awal) as total_stok_awal,
                SUM(stok.pengadaan) as total_pengadaan,
                SUM(stok.jumlah) as total_jumlah,
                SUM(stok.penyaluran) as total_penyaluran,
                SUM(stok.stok_akhir) as total_stok_akhir
            ')
            ->groupBy('distributor.id_distributor', 'distributor.nama_distributor', 'distributor.alamat', 'distributor.kontak');

        if ($request->filled('periode')) {
            $query->where('stok.id_periode', $request->periode);
        }

        $data = $query->orderBy('total_penyaluran', 'desc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Rekap Total per Distributor');
        $sheet->setCellValue('A2', 'Nama Distributor');
        $sheet->setCellValue('B2', 'Alamat');
        $sheet->setCellValue('C2', 'Kontak');
        $sheet->setCellValue('D2', 'Total Stok Awal');
        $sheet->setCellValue('E2', 'Total Pengadaan');
        $sheet->setCellValue('F2', 'Total Jumlah');
        $sheet->setCellValue('G2', 'Total Penyaluran');
        $sheet->setCellValue('H2', 'Total Stok Akhir');

        // Data
        $row = 3;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $item->nama_distributor);
            $sheet->setCellValue('B' . $row, $item->alamat);
            $sheet->setCellValue('C' . $row, $item->kontak);
            $sheet->setCellValue('D' . $row, number_format($item->total_stok_awal, 0, ',', '.'));
            $sheet->setCellValue('E' . $row, number_format($item->total_pengadaan, 0, ',', '.'));
            $sheet->setCellValue('F' . $row, number_format($item->total_jumlah, 0, ',', '.'));
            $sheet->setCellValue('G' . $row, number_format($item->total_penyaluran, 0, ',', '.'));
            $sheet->setCellValue('H' . $row, number_format($item->total_stok_akhir, 0, ',', '.'));
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'rekap_distributor_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function exportPdfDistributor(Request $request)
    {
        $query = DB::table('stok')
            ->join('distributor', 'stok.id_distributor', '=', 'distributor.id_distributor')
            ->join('periode', 'stok.id_periode', '=', 'periode.id_periode')
            ->selectRaw('
                distributor.nama_distributor,
                distributor.alamat,
                distributor.kontak,
                SUM(stok.stok_awal) as total_stok_awal,
                SUM(stok.pengadaan) as total_pengadaan,
                SUM(stok.jumlah) as total_jumlah,
                SUM(stok.penyaluran) as total_penyaluran,
                SUM(stok.stok_akhir) as total_stok_akhir
            ')
            ->groupBy('distributor.id_distributor', 'distributor.nama_distributor', 'distributor.alamat', 'distributor.kontak');

        if ($request->filled('periode')) {
            $query->where('stok.id_periode', $request->periode);
        }

        $data = $query->orderBy('total_penyaluran', 'desc')->get();

        $pdf = Pdf::loadView('laporan.pdf.rekap-distributor', compact('data'));
        return $pdf->download('rekap_distributor_' . date('Y-m-d') . '.pdf');
    }
}
