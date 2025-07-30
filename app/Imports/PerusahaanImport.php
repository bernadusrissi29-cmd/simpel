<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\Kbli;
use App\Models\Perusahaan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PerusahaanImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Cari perusahaan berdasarkan NIB, alamat usaha dan tanggal terbit oss
        $perusahaan = Perusahaan::firstOrCreate(
            [
                'nib' => $row['nib'],
                'alamat_usaha' => $row['alamat_usaha'],
                'tanggal_terbit_oss' => ExcelDate::excelToDateTimeObject($row['tanggal_terbit_oss'])->format('Y-m-d'),
            ],
            [
                'nama_perusahaan' => $row['nama_perusahaan'],
                'no_telp' => $row['nomor_telp'],
            ]
        );


        // Simpan judul KBLI jika belum ada
        if (!empty($row['judul_kbli'])) {
            Kbli::firstOrCreate([
                'id_perusahaan' => $perusahaan->id,
                'judul_kbli' => trim($row['judul_kbli']),
            ]);
        }
        // return null agar model tidak mengembalikan model setiap baris
        return null;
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
