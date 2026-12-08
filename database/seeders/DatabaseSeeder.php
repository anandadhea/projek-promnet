<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Mahasiswa
        User::updateOrCreate(
            ['email' => 'mahasiswa@simap.test'],
            [
                'name' => 'Akun Mahasiswa',
                'password' => 'simap123',
                'role' => 'mahasiswa',
                'dosen_pa_id' => User::where('email', 'dosen@simap.test')->value('id'),
            ]
        );
        
        // Akun Dosen PA
        User::updateOrCreate(
            ['email' => 'dosen@simap.test'],
            [
                'name' => 'Akun Dosen PA',
                'password' => 'simap123',
                'role' => 'dosen-pa',
            ]
        );

        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@simap.test'],
            [
                'name' => 'Akun Admin',
                'password' => 'simap123',
                'role' => 'admin',
            ]
        );

        // Akun Prodi
        User::updateOrCreate(
            ['email' => 'prodi@simap.test'],
            [
                'name' => 'Akun Prodi',
                'password' => 'simap123',
                'role' => 'prodi',
            ]
        );
    }
}

