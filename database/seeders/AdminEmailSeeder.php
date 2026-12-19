<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminEmailSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Kriteria pencarian
            [
                'name'     => 'Admin Utama',
                'password' => Hash::make('password123'), // Ganti dengan password yang diinginkan
                'role'     => 'admin', // Sesuaikan dengan kolom role di tabelmu
            ]
        );
    }
}