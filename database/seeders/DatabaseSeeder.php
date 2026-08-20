<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin
        User::create([
            'name'     => 'Admin Absensi',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // 2. Buat User Pegawai
        User::create([
            'name'     => 'Pegawai Test',
            'email'    => 'pegawai@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'pegawai',
        ]);

        // 3. Panggil Seeder Kantor
        $this->call([
            OfficeSeeder::class,
        ]);
    }
}