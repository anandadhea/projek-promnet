<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Aktivitas;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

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
            'status' => 'terverifikasi',
            'alasan_penolakan' => null,
        ]);

        return redirect()->route('dosen-pa.dashboard')
            ->with('success', 'Aktivitas mahasiswa berhasil diverifikasi.');
    }

    //menampilkan daftar mabim
    public function mahasiswa() {
        $mahasiswa = User::where('role', 'mahasiswa')
        ->where('dosen_pa_id', Auth::id())
        ->withCount(['aktivitas', 'prestasi'])
        ->latest()
        ->get();

        return view('dosen-pa.mahasiswa.index', compact('mahasiswa'));
    }

    //menampilkan monitoring aktivitas mabim
    public function monitoring() {
        $mahasiswaIds =  User::where('role', 'mahasiswa')
            ->where('dosen_pa_id', Auth::id())
            ->pluck('id');

        //mengambil seluruh aktivitas mabim
        $aktivitas = Aktivitas::whereIn('user_id', $mahasiswaIds)
            ->with('mahasiswa')
            ->latest()
            ->get();

        return view('dosen-pa.monitoring.index', compact('aktivitas'));

    }

    // Menampilkan monitoring prestasi mahasiswa bimbingan
    public function monitoringPrestasi()
    {
        $mahasiswaIds = User::where('role', 'mahasiswa')
            ->where('dosen_pa_id', Auth::id())
            ->pluck('id');

        $prestasi = Prestasi::whereIn('user_id', $mahasiswaIds)
            ->with('mahasiswa')
            ->latest()
            ->get();

        return view('dosen-pa.prestasi.index', compact('prestasi'));
    }

    // Menampilkan detail prestasi mahasiswa
    public function detailPrestasi(int $id)
    {
        $prestasi = Prestasi::where('id', $id)
            ->whereHas('mahasiswa', function ($query) {
                $query->where('dosen_pa_id', Auth::id());
            })
            ->with('mahasiswa')
            ->firstOrFail();

        return view('dosen-pa.prestasi.detail', compact('prestasi'));
    }

    //menampilkan detail aktivitas mahasiswa
    public function detailAktivitas(int $id) {
        $aktivitas = Aktivitas::where('id', $id)
            ->whereHas('mahasiswa', function ($query) {
                $query->where('dosen_pa_id', Auth::id());
            })
            ->with('mahasiswa')
            ->firstOrFail();

        return view('dosen-pa.monitoring.detail', compact('aktivitas'));
    }

    //menampilkan daftar aktivitas yang menunggu verifikasi
    public function halamanVerifikasi() {
        $mahasiswaIds = User::where('role', 'mahasiswa')
            ->where('dosen_pa_id', Auth::id())
            ->pluck('id');

        $aktivitas = Aktivitas::whereIn('user_id', $mahasiswaIds)
            ->where('status', 'menunggu')
            ->with('mahasiswa')
            ->latest()
            ->get();

        return view('dosen-pa.verifikasi.index', compact('aktivitas'));
        
    }

    //menolak aktivitas mahasiswa dengan alasa
    public function tolakAktivitas(Request $request, int $id) {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:1000',
        ]);

        $aktivitas = Aktivitas::where('id', $id)
            ->whereHas('mahasiswa', function ($query){
                $query->where('dosen_pa_id', Auth::id());
            })
            ->firstOrFail();

        $aktivitas->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
         ]);

        return redirect()->route('dosen-pa.verifikasi.index')
            ->with('success', 'Aktivitas berhasil ditolak.');
            
    }

    // Memverifikasi prestasi mahasiswa
    public function verifikasiPrestasi(int $id)
    {
        $prestasi = Prestasi::where('id', $id)
            ->whereHas('mahasiswa', function ($query) {
                $query->where('dosen_pa_id', Auth::id());
            })
            ->firstOrFail();

        $prestasi->update([
            'status' => 'terverifikasi',
            'alasan_penolakan' => null,
        ]);

        return redirect()->route('dosen-pa.prestasi.detail', $id)
            ->with('success', 'Prestasi mahasiswa berhasil diverifikasi.');
    }

    // Menolak prestasi mahasiswa
    public function tolakPrestasi(Request $request, int $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:1000',
        ]);

        $prestasi = Prestasi::where('id', $id)
            ->whereHas('mahasiswa', function ($query) {
                $query->where('dosen_pa_id', Auth::id());
            })
            ->firstOrFail();

        $prestasi->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return redirect()->route('dosen-pa.prestasi.detail', $id)
            ->with('success', 'Prestasi mahasiswa berhasil ditolak.');
    }

    
}
