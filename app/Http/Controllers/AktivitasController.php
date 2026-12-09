<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AktivitasController extends Controller
{
    // Menampilkan daftar aktivitas mahasiswa
    public function index()
    {
        $aktivitas = Aktivitas::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('mahasiswa.aktivitas.index', compact('aktivitas'));
    }

    // Menampilkan form tambah aktivitas
    public function create()
    {
        return view('mahasiswa.aktivitas.create');
    }

    // Menyimpan aktivitas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'tingkat' => 'nullable|string|max:255',
            'penyelenggara' => 'nullable|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->except('bukti');

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')
                ->store('bukti-aktivitas', 'public');
        }

        $data['user_id'] = Auth::id();
        $data['status'] = 'menunggu';

        Aktivitas::create($data);

        return redirect()->route('mahasiswa.aktivitas.index')
            ->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    // Menampilkan detail aktivitas
    public function show(int $id)
    {
        $aktivitas = Aktivitas::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('mahasiswa.aktivitas.show', compact('aktivitas'));
    }

    // Menampilkan form edit aktivitas
    public function edit(int $id)
    {
        $aktivitas = Aktivitas::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('mahasiswa.aktivitas.edit', compact('aktivitas'));
    }

    // Memperbarui aktivitas
    public function update(Request $request, int $id)
    {
        $aktivitas = Aktivitas::where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'tingkat' => 'nullable|string|max:255',
            'penyelenggara' => 'nullable|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->except('bukti');

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')
                ->store('bukti-aktivitas', 'public');
        }

        //jika aktivitas ditolak, kirim kembali untuk diverifikasi
        if ($aktivitas->status === 'ditolak') {
            $data['status'] = 'menunggu';
            $data['alasan_penolakan'] = null;
        }

        $aktivitas->update($data);

        return redirect()->route('mahasiswa.aktivitas.index')
            ->with('success', 'Aktivitas berhasil diperbarui!');
    }

    // Menghapus aktivitas
    public function destroy(int $id)
    {
        $aktivitas = Aktivitas::where('user_id', Auth::id())
            ->findOrFail($id);

        $aktivitas->delete();

        return redirect()->route('mahasiswa.aktivitas.index')
            ->with('success', 'Aktivitas berhasil dihapus!');
    }
}
