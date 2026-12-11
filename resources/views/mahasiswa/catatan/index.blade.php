<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Bimbingan | SIMAP</title>
    @vite(['resources/css/mahasiswa.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo KMK">
            <div>
                <h2>SIMAP</h2>
                <p>Sistem Informasi Mahasiswa</p>
            </div>
        </div>

        <nav class="sidebar-menu">

                <p class="menu-heading">MENU UTAMA</p>

                <a href="{{ route('mahasiswa.dashboard') }}" class="menu-link">
                    <span>🏡</span>
                    Dashboard
                </a>

                <a href="{{ route('mahasiswa.profil') }}" class="menu-link">
                    <span>👤</span>
                    Profil Saya
                </a>

                <a href="{{ route('mahasiswa.aktivitas.index') }}" class="menu-link">
                    <span>📚</span>
                    Aktivitas Mahasiswa
                </a>

                <a href="{{ route('mahasiswa.portofolio.index') }}" class="menu-link {{ request()->routeIs('mahasiswa.portofolio.*') ? 'active' : '' }}">
                    <span>🎓</span>
                    Portofolio
                </a>

                <a href="{{ route('mahasiswa.prestasi.index') }}" class="menu-link {{ request()->routeIs('mahasiswa.prestasi.*') ? 'active' : '' }}">
                    <span>🏆</span>
                    Prestasi Saya
                </a>

                <a href="{{ route('mahasiswa.catatan.index') }}" class="menu-link active">
                    <span>📋</span>
                    Catatan Bimbingan
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="menu-link logout-button">
                        <span>↪️</span>
                        Keluar
                    </button>
                </form>

            </nav>
    
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="page-label">Halaman Mahasiswa</p>
                <h2>Catatan Bimbingan</h2>
            </div>

            <div class="user-info">

                <div class="user-text">
                    <p>{{ Auth::user()->name }}</p>
                    <span>Mahasiswa</span>
                </div>

                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

            </div>
            
        </header>

        <section class="welcome-section">
            <div>
                <span class="welcome-label">DOKUMENTASI AKADEMIK</span>
                <h1>Catatan dari Dosen PA 📋</h1>
                <p>
                    Lihat catatan, arahan, dan evaluasi yang diberikan
                    oleh Dosen Pembimbing Akademik selama proses bimbingan.
                </p>
            </div>

            <div class="welcome-decoration">🎓</div>
        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">RIWAYAT BIMBINGAN</span>
                    <h2>Daftar Catatan</h2>
                    <p>Seluruh catatan yang diberikan oleh Dosen PA.</p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Dosen PA</th>
                            <th>Isi Catatan</th>
                            <th>Tanggal Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($catatan as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->dosenPa->name }}</td>
                                <td>{{ $item->catatan }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-data">
                                    Belum ada catatan bimbingan dari Dosen PA.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="dashboard-footer">
            <p>
                © {{ date('Y') }} SIMAP — Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
            </p>
        </footer>

    </main>
</div>

</body>
</html>
