<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Aktivitas;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Auth;

class DosenPaController extends Controller
{
    public function index()
    {
        // Mengambil mahasiswa bimbingan
        $mahasiswa = User::where('role', 'mahasiswa')
            ->where('dosen_pa_id', Auth::id())
            ->latest()
            ->get();

        // Mengambil ID seluruh mahasiswa bimbingan
        $mahasiswaIds = $mahasiswa->pluck('id');

        // Menghitung total aktivitas
        $totalAktivitas = Aktivitas::whereIn('user_id', $mahasiswaIds)
            ->count();

        // Menghitung aktivitas menunggu verifikasi
        $aktivitasMenunggu = Aktivitas::whereIn('user_id', $mahasiswaIds)
            ->where('status', 'menunggu')
            ->count();

        // Menghitung aktivitas terverifikasi
        $aktivitasTerverifikasi = Aktivitas::whereIn('user_id', $mahasiswaIds)
            ->where('status', 'terverifikasi')
            ->count();

        // Menghitung total prestasi
        $totalPrestasi = Prestasi::whereIn('user_id', $mahasiswaIds)
            ->count();

        return view('dosen-pa.index', compact(
            'mahasiswa',
            'totalAktivitas',
            'aktivitasMenunggu',
            'aktivitasTerverifikasi',
            'totalPrestasi'
        ));
    }

    // Memverifikasi aktivitas mahasiswa
    public function verifikasi( int $id)
    {
        $aktivitas = Aktivitas::where('id', $id)
            ->whereHas('mahasiswa', function ($query) {
                $query->where('dosen_pa_id', Auth::id());
            })
            ->firstOrFail();

        $aktivitas->update([
            'status' => 'terverifikasi'
        ]);

        return redirect()->route('dosen-pa.dashboard')
            ->with('success', 'Aktivitas mahasiswa berhasil diverifikasi.');
    }
}
