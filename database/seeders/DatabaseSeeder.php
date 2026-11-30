<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin UKS',
            'email'    => 'admin@uks.test',
            'password' => 'password',
        ]);

        $this->call([
            SiswaSeeder::class,
            ObatSeeder::class,
            KunjunganSeeder::class,
        ]);
    }
}