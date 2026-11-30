<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    private function data(Request $request)
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_kunjungan', '>=', $d))
            ->when($request->sampai, fn ($q, $s) => $q->whereDate('tanggal_kunjungan', '<=', $s))
            ->orderBy('tanggal_kunjungan')
            ->get();
    }

    public function pdf(Request $request)
    {
        $pdf = Pdf::loadView('kunjungan.pdf', [
            'data'   => $this->data($request),
            'dari'   => $request->dari,
            'sampai' => $request->sampai,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-uks.pdf');
    }

    public function excel(Request $request)
    {
        return Excel::download(new KunjunganExport($this->data($request)), 'laporan-kunjungan-uks.xlsx');
    }
}