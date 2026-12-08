<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CatatanBimbingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatatanBimbinganController extends Controller
{
    // Menampilkan daftar catatan bimbingan
    public function index()
    {
        $mahasiswa = User::where('role', 'mahasiswa')
            ->where('dosen_pa_id', Auth::id())
            ->latest()
            ->get();

        $catatan = CatatanBimbingan::where('dosen_pa_id', Auth::id())
            ->with('mahasiswa')
            ->latest()
            ->get();

        return view('dosen-pa.catatan.index', compact(
            'mahasiswa',
            'catatan'
        ));
    }

    // Menampilkan halaman tambah catatan
    public function create()
    {
        $mahasiswa = User::where('role', 'mahasiswa')
            ->where('dosen_pa_id', Auth::id())
            ->get();

        return view('dosen-pa.catatan.create', compact('mahasiswa'));
    }

    // Menyimpan catatan bimbingan
    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'catatan' => 'required|string',
        ]);

        // Memastikan mahasiswa merupakan mahasiswa bimbingan dosen yang login
        $mahasiswa = User::where('id', $request->mahasiswa_id)
            ->where('role', 'mahasiswa')
            ->where('dosen_pa_id', Auth::id())
            ->firstOrFail();

        CatatanBimbingan::create([
            'dosen_pa_id' => Auth::id(),
            'mahasiswa_id' => $mahasiswa->id,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('dosen-pa.catatan.index')
            ->with('success', 'Catatan bimbingan berhasil ditambahkan.');
    }


// Menampilkan halaman edit catatan
public function edit(int $id)
{
    $catatan = CatatanBimbingan::where('id', $id)
        ->where('dosen_pa_id', Auth::id())
        ->firstOrFail();

    $mahasiswa = User::where('role', 'mahasiswa')
        ->where('dosen_pa_id', Auth::id())
        ->get();

    return view('dosen-pa.catatan.edit', compact(
        'catatan',
        'mahasiswa'
    ));
}

// Memperbarui catatan
public function update(Request $request, int $id)
{
    $request->validate([
        'mahasiswa_id' => 'required|exists:users,id',
        'catatan' => 'required|string',
    ]);

    $mahasiswa = User::where('id', $request->mahasiswa_id)
        ->where('role', 'mahasiswa')
        ->where('dosen_pa_id', Auth::id())
        ->firstOrFail();

    $catatan = CatatanBimbingan::where('id', $id)
        ->where('dosen_pa_id', Auth::id())
        ->firstOrFail();

    $catatan->update([
        'mahasiswa_id' => $mahasiswa->id,
        'catatan' => $request->catatan,
    ]);

    return redirect()->route('dosen-pa.catatan.index')
        ->with('success', 'Catatan bimbingan berhasil diperbarui.');
}

// Menghapus catatan
    public function destroy(int $id) {
        $catatan = CatatanBimbingan::where('id', $id)
            ->where('dosen_pa_id', Auth::id())
            ->firstOrFail();

        $catatan->delete();

        return redirect()->route('dosen-pa.catatan.index')
        ->with('success', 'Catatan bimbingan berhasil dihapus.');
}


    

}