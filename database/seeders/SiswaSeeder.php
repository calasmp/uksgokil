<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nis' => '2425001', 'nama' => 'Andi Pratama',  'kelas' => 'XI PPLG 1', 'jenis_kelamin' => 'L'],
            ['nis' => '2425002', 'nama' => 'Siti Rahma',    'kelas' => 'XI PPLG 1', 'jenis_kelamin' => 'P'],
            ['nis' => '2425003', 'nama' => 'Budi Santoso',  'kelas' => 'XI PPLG 2', 'jenis_kelamin' => 'L'],
            ['nis' => '2425004', 'nama' => 'Dewi Lestari',  'kelas' => 'XI TKJ 1',  'jenis_kelamin' => 'P'],
            ['nis' => '2425005', 'nama' => 'Rizky Maulana', 'kelas' => 'X PPLG 1',  'jenis_kelamin' => 'L'],
        ];

        foreach ($data as $row) {
            Siswa::create($row);
        }
    }
}