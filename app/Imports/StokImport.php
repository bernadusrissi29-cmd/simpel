<?php

namespace App\Imports;

use App\Models\Distributor;
use App\Models\Komoditas;
use App\Models\Periode;
use App\Models\Stok;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class StokImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $periode = null;
        $komoditas = null;
        $distributor = null;

        foreach ($rows->skip(1) as $row) {
            // PERIODE (fill down)
            if (!empty($row[0])) {
                [$bulanText, $tahun] = explode('-', $row[0]);
                $bulanText = ucfirst(strtolower(trim($bulanText))); // rapikan teks

                $mapBulan = [
                    'Jan' => '01',
                    'Feb' => '02',
                    'Mar' => '03',
                    'Apr' => '04',
                    'Mei' => '05',
                    'Jun' => '06',
                    'Jul' => '07',
                    'Agu' => '08',
                    'Sep' => '09',
                    'Okt' => '10',
                    'Nov' => '11',
                    'Des' => '12',
                ];

                $bulan = $mapBulan[$bulanText] ?? null;

                if ($bulan && is_numeric($tahun)) {
                    $periode = Periode::firstOrCreate([
                        'bulan'        => $bulan,
                        'tahun'        => $tahun,
                        'nama_periode' => strtolower(trim($row[0])),
                    ]);
                }
            }

            // KOMODITAS (fill down)
            if (!empty($row[1])) {
                $komoditas = Komoditas::firstOrCreate([
                    'nama_komoditas' => strtolower(trim($row[1])),
                ]);
            }

            // DISTRIBUTOR (fill down)
            if (!empty($row[2])) {
                $distributor = Distributor::firstOrCreate([
                    'nama_distributor' => trim($row[2]),
                ]);
            }

            // NAMA PRODUK wajib
            $namaProduk = trim($row[3] ?? '');
            if ($namaProduk === '') {
                continue; // skip baris kosong tanpa produk
            }

            // HARGA
            $harga = null;
            if (!empty($row[4]) && $row[4] !== '-' && strtolower($row[4]) !== 'rp-') {
                // hilangkan "Rp", titik, koma dsb
                $harga = preg_replace('/[^0-9]/', '', $row[4]);
                $harga = $harga !== '' ? (float)$harga : null;
            }

            // SATUAN
            $satuan = !empty($row[5]) ? trim($row[5]) : null;

            // DATA NUMERIC (stok dll)
            $stokAwal   = is_numeric($row[6]) ? (float)$row[6] : null;
            $pengadaan  = is_numeric($row[7]) ? (float)$row[7] : null;
            $jumlah     = is_numeric($row[8])
                ? (float)$row[8]
                : (($stokAwal ?? 0) + ($pengadaan ?? 0));

            $penyaluran = is_numeric($row[9]) ? (float)$row[9] : null;
            $stokAkhir  = is_numeric($row[10])
                ? (float)$row[10]
                : (($jumlah ?? 0) - ($penyaluran ?? 0));

            // SIMPAN
            Stok::create([
                'periode_id'     => $periode?->id,
                'distributor_id' => $distributor?->id,
                'komoditas_id'   => $komoditas?->id,
                'nama_produk'    => $namaProduk,
                'satuan'         => $satuan,
                'harga'          => $harga,
                'stok_awal'      => $stokAwal,
                'pengadaan'      => $pengadaan,
                'jumlah'         => $jumlah,
                'penyaluran'     => $penyaluran,
                'stok_akhir'     => $stokAkhir,
            ]);
        }
    }
}
