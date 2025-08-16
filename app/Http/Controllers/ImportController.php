<?php

namespace App\Http\Controllers;

use App\Imports\KbliImport;
use Illuminate\Http\Request;
use App\Imports\PerusahaanImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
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
}
