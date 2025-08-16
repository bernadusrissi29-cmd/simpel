<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\Kbli;
use App\Models\Perusahaan;
use App\Models\PerusahaanKbli;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PerusahaanImport implements ToCollection, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            // 1. Simpan perusahaan
            $perusahaan = Perusahaan::firstOrCreate(
                [
                    'nib' => $row['nib'],
                    'alamat_usaha' => $row['alamat_usaha'],
                    'tanggal_terbit_oss' => ExcelDate::excelToDateTimeObject($row['tanggal_terbit_oss'])->format('Y-m-d'),
                ], // cek duplikat by NIB / alamat
                [
                    'nama_perusahaan' => $row['nama_perusahaan'],
                    'no_telp' => $row['nomor_telp'],
                ]
            );

            // 2. Cek KBLI
            $kbli = Kbli::firstOrCreate(
                ['kode_kbli' => $row['kode_kbli']],
                ['judul_kbli' => $row['judul_kbli']]
            );

            // 3. Simpan ke pivot perusahaan_kbli
            PerusahaanKbli::firstOrCreate([
                'perusahaan_id' => $perusahaan->id,
                'kbli_id' => $kbli->id,
            ]);
        }
    }
    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
