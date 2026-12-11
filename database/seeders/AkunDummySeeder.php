<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KelompokMabim;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunDummySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('id', 3)->first();

        $admin->update([
            'name' => 'Admin SIMAP',
            'email' => 'admin.simap@upi.edu',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $prodi = User::where('id', 4)->first();

        $prodi->update([
            'name' => 'Admin Program Studi',
            'email' => 'prodi.pikom@upi.edu',
            'role' => 'prodi',
            'status' => 'aktif',
        ]);

        $dosen1 = User::where('id', 2)->first();

        $dosen1->update([
            'name' => 'Eka Fitrajaya',
            'email' => 'ekafitrajaya@upi.edu',
            'role' => 'dosen-pa',
            'status' => 'aktif',
        ]);

        $dosen2 = User::updateOrCreate(
            ['email' => 'jajangkusnendar@upi.edu'],
            [
                'name' => 'Jajang Kusnendar',
                'password' => Hash::make('simap123'),
                'role' => 'dosen-pa',
                'status' => 'aktif',
            ]
        );

    
        $kelompok1 = KelompokMabim::updateOrCreate(
            ['nama_kelompok' => 'Mabim Pak Eka'],
            ['dosen_pa_id' => $dosen1->id]
        );

        $kelompok2 = KelompokMabim::updateOrCreate(
            ['nama_kelompok' => 'Mabim Pak Jajang'],
            ['dosen_pa_id' => $dosen2->id]
        );

        $mahasiswa = [
            [
                'name' => 'Ananda Dhea Puspita',
                'email' => 'anandadhea@student.upi.edu',
                'nim' => '2501234',
                'dosen' => $dosen1,
                'kelompok' => $kelompok1,
            ],
            [
                'name' => 'Salsabila',
                'email' => 'salsabila@student.upi.edu',
                'nim' => '2501235',
                'dosen' => $dosen1,
                'kelompok' => $kelompok1,
            ],
            [
                'name' => 'Khansa Lathifah Audrya',
                'email' => 'khansalathifah@student.upi.edu',
                'nim' => '2501236',
                'dosen' => $dosen1,
                'kelompok' => $kelompok1,
            ],
            [
                'name' => 'Sylvia Amanda Salsabila',
                'email' => 'sylviaamanda@student.upi.edu',
                'nim' => '2501237',
                'dosen' => $dosen1,
                'kelompok' => $kelompok1,
            ],
            [
                'name' => 'Ceyra Fransessca',
                'email' => 'ceyrafranss@student.upi.edu',
                'nim' => '2501238',
                'dosen' => $dosen1,
                'kelompok' => $kelompok1,
            ],
            [
                'name' => 'Rafli Abadissalam',
                'email' => 'rafliabadissalam@student.upi.edu',
                'nim' => '2501239',
                'dosen' => $dosen2,
                'kelompok' => $kelompok2,
            ],
            [
                'name' => 'Muhamaz Zaldi Nugaraha',
                'email' => 'zaldinugraha@student.upi.edu',
                'nim' => '2501240',
                'dosen' => $dosen2,
                'kelompok' => $kelompok2,
            ],
            [
                'name' => 'Pramoedya Sajiwa',
                'email' => 'pramsajiwa@student.upi.edu',
                'nim' => '2501241',
                'dosen' => $dosen2,
                'kelompok' => $kelompok2,
            ],
            [
                'name' => 'Yummierls Kinanti',
                'email' => 'yumikinanti@student.upi.edu',
                'nim' => '2501242',
                'dosen' => $dosen2,
                'kelompok' => $kelompok2,
            ],
            [
                'name' => 'Samudra Hindia',
                'email' => 'samudhindia0@student.upi.edu',
                'nim' => '2501243',
                'dosen' => $dosen2,
                'kelompok' => $kelompok2,
            ],
        ];

        foreach ($mahasiswa as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('simap123'),
                    'role' => 'mahasiswa',
                    'status' => 'aktif',
                    'dosen_pa_id' => $data['dosen']->id,
                    'kelompok_mabim_id' => $data['kelompok']->id,
                ]
            );
        }
    }
}
