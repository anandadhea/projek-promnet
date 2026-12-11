<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Prodi | SIMAP</title>
    @vite(['resources/css/prodi.css', 'resources/js/app.js'])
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

            <a href="{{ route('prodi.dashboard') }}" class="active">
                🏡 Dashboard
            </a>

            <a href="{{ route('prodi.rekap-aktivitas') }}">
                📊 Rekap Aktivitas Mahasiswa
            </a>

            <a href="{{ route('prodi.monitoring-keterlibatan') }}">
                👥 Monitoring Keterlibatan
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
                <h2>Dashboard Program Studi</h2>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">🎓</div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Program Studi</span>
                </div>
            </div>

        </header>

        <section class="welcome-section">

            <div>
                <span class="welcome-label">HALO, PROGRAM STUDI!</span>

                <h1>Selamat Datang, {{ Auth::user()->name }} 👋</h1>

                <p>
                    Pantau perkembangan aktivitas dan keterlibatan mahasiswa
                    secara menyeluruh melalui sistem SIMAP.
                </p>
            </div>

            <div class="welcome-decoration">🎓</div>

        </section>

        <section class="summary-section">

            <div class="summary-card">
                <div class="summary-icon">👥</div>
                <div>
                    <p>Total Mahasiswa</p>
                    <h2>{{ $totalMahasiswa ?? 0 }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">📋</div>
                <div>
                    <p>Total Aktivitas</p>
                    <h2>{{ $totalAktivitas ?? 0 }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">🏆</div>
                <div>
                    <p>Total Prestasi</p>
                    <h2>{{ $totalPrestasi ?? 0 }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">🌱</div>
                <div>
                    <p>Mahasiswa Berkegiatan</p>
                    <h2>{{ $mahasiswaBerkegiatan ?? 0 }}</h2>
                </div>
            </div>

        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">MONITORING PROGRAM STUDI</span>
                    <h2>Aktivitas Mahasiswa Terbaru</h2>
                    <p>
                        Informasi aktivitas mahasiswa yang telah tercatat
                        dalam sistem SIMAP.
                    </p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Nama Aktivitas</th>
                            <th>Jenis Aktivitas</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($aktivitasTerbaru ?? [] as $index => $aktivitas)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $aktivitas->mahasiswa->name ?? '-' }}</td>
                                <td>{{ $aktivitas->nama_aktivitas ?? '-' }}</td>
                                <td>{{ $aktivitas->kategori ?? '-' }}</td>
                                <td>
                                    {{ $aktivitas->tanggal_mulai
                                        ? \Carbon\Carbon::parse($aktivitas->tanggal_mulai)->format('d/m/Y')
                                        : '-' }}
                                </td>
                                <td>{{ ucfirst($aktivitas->status ?? '-') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center;">
                                    Belum ada aktivitas mahasiswa.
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
