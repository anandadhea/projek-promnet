<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\KelompokMabim;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{

    // Menampilkan data mahasiswa
    public function mahasiswa()
    {
        $mahasiswa = User::where('role', 'mahasiswa')
            ->with(['dosenPa', 'kelompokMabim'])
            ->get();

        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    // Menampilkan form tambah mahasiswa
    public function formTambahMahasiswa()
    {
        $kelompok = KelompokMabim::with('dosenPa')->get();

        return view('admin.mahasiswa.create', compact('kelompok'));
    }

    // Menyimpan data mahasiswa
    public function simpanMahasiswa(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'kelompok_mabim_id' => [
                'nullable',
                Rule::exists('kelompok_mabim', 'id'),
            ],
        ]);

        $kelompok = null;

        if ($request->filled('kelompok_mabim_id')) {
            $kelompok = KelompokMabim::findOrFail($request->kelompok_mabim_id);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
            'kelompok_mabim_id' => $kelompok?->id,
            'dosen_pa_id' => $kelompok?->dosen_pa_id,
        ]);

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    // Menampilkan form edit mahasiswa
    public function formEditMahasiswa(int $id)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);
        $kelompok = KelompokMabim::with('dosenPa')->get();

        return view('admin.mahasiswa.edit', compact('mahasiswa', 'kelompok'));
    }

    // Memperbarui data mahasiswa
    public function updateMahasiswa(Request $request, int $id)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $mahasiswa->id,
            'password' => 'nullable|min:8',
            'kelompok_mabim_id' => [
                'nullable',
                Rule::exists('kelompok_mabim', 'id'),
            ],
        ]);

        $kelompok = null;

        if ($request->filled('kelompok_mabim_id')) {
            $kelompok = KelompokMabim::findOrFail($request->kelompok_mabim_id);
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'kelompok_mabim_id' => $kelompok?->id,
            'dosen_pa_id' => $kelompok?->dosen_pa_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $mahasiswa->update($data);

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    // Menghapus data mahasiswa
    public function hapusMahasiswa(int $id)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);

        $mahasiswa->delete();

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    // Menampilkan data dosen
    public function dosen()
    {
        $dosen = User::where('role', 'dosen-pa')->get();

        return view('admin.dosen.index', compact('dosen'));
    }

    // Menampilkan form tambah dosen
    public function formTambahDosen()
    {
        return view('admin.dosen.create');
    }

    // Menyimpan data dosen
    public function simpanDosen(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'dosen-pa',
        ]);

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    // Menampilkan form edit dosen
    public function formEditDosen(int $id)
    {
        $dosen = User::where('role', 'dosen-pa')->findOrFail($id);

        return view('admin.dosen.edit', compact('dosen'));
    }

    // Memperbarui data dosen
    public function updateDosen(Request $request, int $id)
    {
        $dosen = User::where('role', 'dosen-pa')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $dosen->id,
            'password' => 'nullable|min:8',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $dosen->update($data);

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    // Menghapus data dosen
    public function hapusDosen(int $id)
    {
        $dosen = User::where('role', 'dosen-pa')->findOrFail($id);

        if ($dosen->mahasiswaBimbingan()->exists()) {
            return redirect()->route('admin.dosen.index')
                ->with('error', 'Dosen masih memiliki mahasiswa bimbingan. Ubah penugasan mahasiswa terlebih dahulu.');
        }

        $dosen->delete();

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }

    // Menampilkan seluruh akun pengguna
    public function akunPengguna()
    {
        $pengguna = User::all();

        return view('admin.akun.index', compact('pengguna'));
    }

    // Mengubah status akun pengguna
    public function updateStatusAkun(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $akun = User::findOrFail($id);

        // Admin tidak boleh mengubah status akunnya sendiri
        if ($akun->id == $request->user()->getAuthIdentifier()) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat mengubah status akun sendiri.');
        }

        $akun->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.akun.index')
            ->with('success', 'Status akun berhasil diperbarui.');
    }

    // Menampilkan data kelompok Mabim
    public function kelompokMabim()
    {
        $kelompok = KelompokMabim::with('dosenPa')
            ->withCount('mahasiswa')
            ->get();

        return view('admin.kelompok.index', compact('kelompok'));
    }

    // Menampilkan form tambah kelompok
    public function formTambahKelompok()
    {
        $dosen = User::where('role', 'dosen-pa')->get();

        return view('admin.kelompok.create', compact('dosen'));
    }

    // Menyimpan kelompok Mabim
    public function simpanKelompok(Request $request)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:255',
            'dosen_pa_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'dosen-pa'),
            ],
        ]);

        KelompokMabim::create([
            'nama_kelompok' => $request->nama_kelompok,
            'dosen_pa_id' => $request->dosen_pa_id,
        ]);

        return redirect()->route('admin.kelompok.index')
            ->with('success', 'Kelompok Mabim berhasil ditambahkan.');
    }

    // Menampilkan form edit kelompok
    public function formEditKelompok(int $id)
    {
        $kelompok = KelompokMabim::findOrFail($id);
        $dosen = User::where('role', 'dosen-pa')->get();

        return view('admin.kelompok.edit', compact('kelompok', 'dosen'));
    }

    // Memperbarui kelompok Mabim
    public function updateKelompok(Request $request, int $id)
    {
        $kelompok = KelompokMabim::findOrFail($id);

        $request->validate([
            'nama_kelompok' => 'required|string|max:255',
            'dosen_pa_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'dosen-pa'),
            ],
        ]);

        $kelompok->update([
            'nama_kelompok' => $request->nama_kelompok,
            'dosen_pa_id' => $request->dosen_pa_id,
        ]);

        // Menyesuaikan dosen PA mahasiswa dalam kelompok
        User::where('kelompok_mabim_id', $kelompok->id)
            ->where('role', 'mahasiswa')
            ->update([
                'dosen_pa_id' => $request->dosen_pa_id,
            ]);

        return redirect()->route('admin.kelompok.index')
            ->with('success', 'Data kelompok Mabim berhasil diperbarui.');
    }

    // Menghapus kelompok Mabim
    public function hapusKelompok(int $id)
    {
        $kelompok = KelompokMabim::findOrFail($id);

        // Melepaskan mahasiswa dari kelompok sebelum kelompok dihapus
        User::where('kelompok_mabim_id', $kelompok->id)
            ->where('role', 'mahasiswa')
            ->update([
                'kelompok_mabim_id' => null,
                'dosen_pa_id' => null,
            ]);

        $kelompok->delete();

        return redirect()->route('admin.kelompok.index')
            ->with('success', 'Kelompok Mabim berhasil dihapus.');
    }
}
