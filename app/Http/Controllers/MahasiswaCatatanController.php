<?php

namespace App\Http\Controllers;

use App\Models\CatatanBimbingan;
use Illuminate\Support\Facades\Auth;

class MahasiswaCatatanController extends Controller
{
    public function index()
    {
        // Mengambil catatan bimbingan untuk mahasiswa yang sedang login
        $catatan = CatatanBimbingan::where('mahasiswa_id', Auth::id())
            ->with('dosenPa')
            ->latest()
            ->get();

        return view('mahasiswa.catatan.index', compact('catatan'));
    }
}
