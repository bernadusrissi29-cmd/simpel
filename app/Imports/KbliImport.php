<?php

namespace App\Imports;

use App\Models\Kbli;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class KbliImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    /**
     * @param Collection $collection
     */
    public function model(array $row)
    {
        // Cari pelaku_usaha berdasarkan NIB, alamat usaha dan tanggal terbit oss
        $kbli = Kbli::firstOrCreate(
            [
                'kode_kbli' => $row['kode_kbli'],
                'judul_kbli' => $row['judul_kbli'],
            ]
        );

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
