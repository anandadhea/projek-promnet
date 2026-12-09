<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mahasiswa Bimbingan</title>

    @vite(['resources/css/dosen-pa.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">

        <div class="sidebar-logo">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo KMK UPI">
            <h2>SIMAP</h2>
            <p>Sistem Informasi Aktivitas Mahasiswa</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('dosen-pa.dashboard') }}">
                🏡 Dashboard
            </a>

            <a href="{{ route('dosen-pa.mahasiswa.index') }}" class="active">
                👥 Mahasiswa Bimbingan
            </a>

            <a href="{{ route('dosen-pa.monitoring.index') }}">
                📚 Monitoring Aktivitas
            </a>

            <a href="{{ route('dosen-pa.prestasi.index') }}">
                🏆 Monitoring Prestasi
            </a>

            <a href="{{ route('dosen-pa.verifikasi.index') }}">
                📝 Verifikasi Aktivitas
            </a>

            <a href="{{ route('dosen-pa.catatan.index') }}">
                📋 Catatan Bimbingan
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link logout-button">
                    ↪️ Keluar
                </button>
            </form>
        </nav>

        <div class="sidebar-footer">
            <p>SIMAP • KEMAKOM UPI</p>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="topbar-subtitle">
                    Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
                </p>
                <h2>Mahasiswa Bimbingan</h2>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">👨‍🏫</div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Dosen Pembimbing Akademik</span>
                </div>
            </div>
        </header>

        <section class="welcome-section">
            <div>
                <span class="welcome-label">DATA BIMBINGAN</span>

                <h1>Mahasiswa Bimbingan 🎓</h1>

                <p>
                    Kenali dan pantau perkembangan mahasiswa yang berada
                    dalam bimbingan akademikmu melalui SIMAP.
                </p>
            </div>

            <div class="welcome-decoration">👥</div>
        </section>

        <section class="summary-section">

            <div class="summary-card">
                <div class="summary-icon">👥</div>
                <div>
                    <p>Total Mahasiswa Bimbingan</p>
                    <h2>{{ $mahasiswa->count() }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">📚</div>
                <div>
                    <p>Total Aktivitas</p>
                    <h2>{{ $mahasiswa->sum('aktivitas_count') }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">🏆</div>
                <div>
                    <p>Total Prestasi</p>
                    <h2>{{ $mahasiswa->sum('prestasi_count') }}</h2>
                </div>
            </div>

        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">DAFTAR BIMBINGAN</span>

                    <h2>Seluruh Mahasiswa</h2>

                    <p>
                        Informasi mahasiswa yang telah ditetapkan sebagai
                        mahasiswa bimbingan akademikmu.
                    </p>
                </div>
            </div>

            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Email</th>
                            <th>Aktivitas</th>
                            <th>Prestasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($mahasiswa as $index => $item)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $item->name }}</strong>
                                </td>

                                <td>{{ $item->email }}</td>

                                <td>
                                    {{ $item->aktivitas_count }} Aktivitas
                                </td>

                                <td>
                                    {{ $item->prestasi_count }} Prestasi
                                </td>

                                <td>
                                    <span class="status-badge">
                                        Mahasiswa
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-data">
                                    Belum ada mahasiswa yang ditetapkan
                                    sebagai mahasiswa bimbingan.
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
