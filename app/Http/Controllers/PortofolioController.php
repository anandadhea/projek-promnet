<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Auth;

class PortofolioController extends Controller
{
    public function index()
    {
        $aktivitas = Aktivitas::where('user_id', Auth::id())
            ->latest()
            ->get();

        $prestasi = Prestasi::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('mahasiswa.portofolio.index', compact(
            'aktivitas',
            'prestasi'
        ));
    }
}
