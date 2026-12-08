<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasi = Prestasi::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('mahasiswa.prestasi.index', compact('prestasi'));
    }

    // Menampilkan halaman tambah prestasi
    public function create()
    {
        return view('mahasiswa.prestasi.create');
    }

    // Menyimpan data prestasi baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_prestasi' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'tingkat' => 'nullable|string|max:100',
            'peringkat' => 'nullable|string|max:100',
            'penyelenggara' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->except('bukti');

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')
                ->store('bukti-prestasi', 'public');
        }

        $data['user_id'] = Auth::id();
        $data['status'] = 'menunggu';

        Prestasi::create($data);

        return redirect()
            ->route('mahasiswa.prestasi.index')
            ->with('success', 'Prestasi berhasil ditambahkan!');
    }

    // Menampilkan detail prestasi
    public function show(int $id)
    {
        $prestasi = Prestasi::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('mahasiswa.prestasi.show', compact('prestasi'));
    }

    // Menampilkan halaman edit prestasi
    public function edit(int $id)
    {
        $prestasi = Prestasi::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('mahasiswa.prestasi.edit', compact('prestasi'));
    }

    // Memperbarui data prestasi
    public function update(Request $request, int $id)
    {
        $prestasi = Prestasi::where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'nama_prestasi' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'tingkat' => 'nullable|string|max:100',
            'peringkat' => 'nullable|string|max:100',
            'penyelenggara' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->except('bukti');

        if ($request->hasFile('bukti')) {
            if ($prestasi->bukti) {
                Storage::disk('public')->delete($prestasi->bukti);
            }

            $data['bukti'] = $request->file('bukti')
                ->store('bukti-prestasi', 'public');
        }

        $data['status'] = 'menunggu';

        $prestasi->update($data);

        return redirect()
            ->route('mahasiswa.prestasi.index')
            ->with('success', 'Prestasi berhasil diperbarui!');
    }

    // Menghapus data prestasi
    public function destroy(int $id)
    {
        $prestasi = Prestasi::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($prestasi->bukti) {
            Storage::disk('public')->delete($prestasi->bukti);
        }

        $prestasi->delete();

        return redirect()
            ->route('mahasiswa.prestasi.index')
            ->with('success', 'Prestasi berhasil dihapus!');
    }
}
