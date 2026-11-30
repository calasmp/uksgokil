<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_obat' => 'Paracetamol 500mg', 'jenis' => 'Tablet', 'stok' => 50,  'satuan' => 'tablet'],
            ['nama_obat' => 'Antasida',          'jenis' => 'Tablet', 'stok' => 30,  'satuan' => 'tablet'],
            ['nama_obat' => 'Minyak Kayu Putih', 'jenis' => 'Cair',   'stok' => 10,  'satuan' => 'botol'],
            ['nama_obat' => 'Betadine',          'jenis' => 'P3K',    'stok' => 4,   'satuan' => 'botol'],
            ['nama_obat' => 'Plester Luka',      'jenis' => 'P3K',    'stok' => 100, 'satuan' => 'pcs'],
        ];

        foreach ($data as $row) {
            Obat::create($row);
        }
    }
}