<?php

namespace App\Http\Controllers;

use App\Imports\KbliImport;
use App\Imports\StokImport;
use Illuminate\Http\Request;
use App\Imports\PerusahaanImport;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function importPelakuUsaha(Request $request)
    {
        try {
            // Validate file
            $request->validate([
                'excel_file' => 'required|mimes:xlsx,xls|max:10240' // Max 10MB
            ]);

            $import = new PerusahaanImport();

            // Import the file
            Excel::import($import, $request->file('excel_file'));

            $importedCount = $import->getImportedCount();
            $skippedCount = $import->getSkippedCount();
            $errors = $import->getErrors();

            $message = sprintf(
                'Import berhasil! Data yang diimpor: %d, Data yang dilewati: %d',
                $importedCount,
                $skippedCount
            );

            // Return JSON response instead of redirect
            return response()->json([
                'success' => true,
                'message' => $message,
                'imported_count' => $importedCount,
                'failed_count' => count($errors),
                'skipped_count' => $skippedCount,
                'errors' => array_slice($errors, 0, 5) // Only first 5 errors
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak valid: ' . implode(', ', $e->errors()['excel_file'] ?? ['Validation error'])
            ], 422);
        } catch (\Exception $e) {
            Log::error('Import failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Import gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function importPerusahaan(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new PerusahaanImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data berhasil diimpor!');
    }
    public function importKbli(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new KbliImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data berhasil diimpor!');
    }

    public function importStok(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new StokImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data berhasil diimport!');
    }
}
