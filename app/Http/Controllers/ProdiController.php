<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Aktivitas;
use App\Models\Prestasi;

class ProdiController extends Controller
{
    // Dashboard Program Studi
    public function index()
    {
        // Menghitung total mahasiswa
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        // Menghitung seluruh aktivitas mahasiswa
        $totalAktivitas = Aktivitas::count();

        // Menghitung seluruh prestasi mahasiswa
        $totalPrestasi = Prestasi::count();

        // Menghitung mahasiswa yang sudah memiliki aktivitas
        $mahasiswaBerkegiatan = Aktivitas::distinct('user_id')
            ->count('user_id');

        // Mengambil aktivitas terbaru beserta nama mahasiswa
        $aktivitasTerbaru = Aktivitas::with('mahasiswa')
            ->latest()
            ->take(5)
            ->get();

        return view('prodi.index', compact(
            'totalMahasiswa',
            'totalAktivitas',
            'totalPrestasi',
            'mahasiswaBerkegiatan',
            'aktivitasTerbaru'
        ));
    }

    // Rekap Aktivitas Mahasiswa
    public function rekapAktivitas()
    {
        $aktivitas = Aktivitas::with('mahasiswa.dosenPa')
            ->latest()
            ->get();

        return view('prodi.rekap-aktivitas', compact('aktivitas'));
    }

    // Monitoring Keterlibatan Mahasiswa
    public function monitoringKeterlibatan()
    {
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        $mahasiswaTerlibat = Aktivitas::distinct('user_id')
            ->count('user_id');

        $rekapKategori = Aktivitas::select('kategori')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('kategori')
            ->get();

        return view('prodi.monitoring-keterlibatan', compact(
            'totalMahasiswa',
            'mahasiswaTerlibat',
            'rekapKategori'
        ));
    }
}
