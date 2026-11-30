<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['siswa_id' => 1, 'obat_id' => 1, 'tanggal_kunjungan' => now()->subDays(3), 'keluhan' => 'Demam dan pusing',    'tindakan' => 'Istirahat di UKS', 'jumlah_obat' => 1],
            ['siswa_id' => 2, 'obat_id' => 2, 'tanggal_kunjungan' => now()->subDays(2), 'keluhan' => 'Sakit maag',          'tindakan' => 'Diberi obat',      'jumlah_obat' => 1],
            ['siswa_id' => 3, 'obat_id' => 5, 'tanggal_kunjungan' => now()->subDay(),   'keluhan' => 'Luka lecet di lutut', 'tindakan' => 'Dibersihkan',      'jumlah_obat' => 2],
            ['siswa_id' => 1, 'obat_id' => 3, 'tanggal_kunjungan' => now(),             'keluhan' => 'Masuk angin',         'tindakan' => null,               'jumlah_obat' => 1],
        ];

        foreach ($data as $row) {
            Kunjungan::create($row);
        }
    }
}