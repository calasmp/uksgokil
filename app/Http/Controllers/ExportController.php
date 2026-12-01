<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    private function data(Request $request)
    {
        return KunjunganController::cari($request)
            ->orderBy('tanggal_kunjungan')
            ->orderBy('id')
            ->get();
    }

    public function pdf(Request $request)
    {
        $pdf = Pdf::loadView('kunjungan.pdf', [
            'data' => $this->data($request),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-uks.pdf');
    }

    public function excel(Request $request)
    {
        return Excel::download(new KunjunganExport($this->data($request)), 'laporan-kunjungan-uks.xlsx');
    }
}
