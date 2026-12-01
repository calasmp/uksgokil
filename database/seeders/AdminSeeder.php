<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@uks.test'],
            ['name' => 'Admin UKS', 'password' => 'admin123'],
        );
    }
}
