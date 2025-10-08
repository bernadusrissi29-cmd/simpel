<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\Kbli;
use App\Models\PelakuUsaha;
use App\Models\PerusahaanKbli;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\ToCollection;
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
    private $importedCount = 0;
    private $skippedCount = 0;
    private $errors = [];

    public function model(array $row)
    {
        try {
            // Validate required fields
            if (empty($row['nib']) || empty($row['nama_perusahaan']) || empty($row['judul_kbli'])) {
                $this->skippedCount++;
                $this->errors[] = "Baris dengan data tidak lengkap: NIB, Nama Perusahaan, atau Judul KBLI kosong";
                return null;
            }

            DB::beginTransaction();

            // Step 1: Check NIB - Case insensitive and trim whitespace
            $nib = trim($row['nib']);
            $pelakuUsaha = PelakuUsaha::where('nib', $nib)->first();

            if (!$pelakuUsaha) {
                // Create new PelakuUsaha if NIB doesn't exist
                $tanggalTerbit = null;
                if (!empty($row['tanggal_terbit_oss'])) {
                    try {
                        // Handle different date formats
                        if (is_numeric($row['tanggal_terbit_oss'])) {
                            // Excel date serial number
                            $tanggalTerbit = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_terbit_oss']);
                        } else {
                            // String date
                            $tanggalTerbit = Carbon::createFromFormat('Y-m-d', $row['tanggal_terbit_oss']);
                        }
                    } catch (\Exception $e) {
                        // If date parsing fails, leave as null
                        Log::warning("Failed to parse date: " . $row['tanggal_terbit_oss']);
                    }
                }

                $pelakuUsaha = PelakuUsaha::create([
                    'nama_pelaku_usaha' => trim($row['nama_perusahaan']),
                    'alamat_usaha' => trim($row['alamat_usaha'] ?? ''),
                    'nib' => $nib,
                    'tanggal_terbit_oss' => $tanggalTerbit,
                    'no_telp' => trim($row['nomor_telp'] ?? '')
                ]);
            }

            // Step 2: Check KBLI - Case insensitive comparison
            $judulKbli = trim($row['judul_kbli']);
            $kbli = Kbli::whereRaw('LOWER(judul_kbli) = ?', [strtolower($judulKbli)])->first();

            if (!$kbli) {
                // Create new KBLI if not exists
                $kbli = Kbli::create([
                    'judul_kbli' => $judulKbli,
                    'kode_kbli' => '11' // Default value as specified
                ]);
            }

            // Step 3: Check if relationship already exists in data_usaha
            $existingDataUsaha = PerusahaanKbli::where('pelaku_usaha_id', $pelakuUsaha->id)
                ->where('kbli_id', $kbli->id)
                ->first();

            if (!$existingDataUsaha) {
                // Step 4 & 5: Create relationship only if it doesn't exist
                PerusahaanKbli::create([
                    'pelaku_usaha_id' => $pelakuUsaha->id,
                    'kbli_id' => $kbli->id
                ]);

                $this->importedCount++;
            } else {
                $this->skippedCount++;
            }

            DB::commit();
            return null; // We handle the creation manually

        } catch (\Exception $e) {
            DB::rollBack();
            $this->errors[] = "Error processing row with NIB {$row['nib']}: " . $e->getMessage();
            Log::error("Import error: " . $e->getMessage(), ['row' => $row]);
            return null;
        }
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }

    public function getSkippedCount(): int
    {
        return $this->skippedCount;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
