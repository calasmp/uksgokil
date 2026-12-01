<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KunjunganExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    private int $no = 0;

    public function __construct(private Collection $data)
    {
    }

    public function collection(): Enumerable
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Nama Siswa', 'Kelas', 'Jurusan', 'Keluhan', 'Obat', 'Jumlah'];
    }

    public function map(mixed $row): array
    {
        return [
            ++$this->no,
            $row->tanggal_kunjungan->format('d-m-Y'),
            $row->siswa->nama,
            $row->siswa->kelas,
            $row->siswa->jurusan,
            $row->keluhan,
            $row->obat->nama_obat,
            $row->jumlah_obat . ' ' . $row->obat->satuan,
        ];
    }
}