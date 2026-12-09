<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Monitoring Aktivitas | SIMAP</title>

    @vite(['resources/css/dosen-pa.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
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

            <a href="{{ route('dosen-pa.mahasiswa.index') }}">
                👥 Mahasiswa Bimbingan
            </a>

            <a href="{{ route('dosen-pa.monitoring.index') }}" class="active">
                📚 Monitoring Aktivitas
            </a>

            <a href="{{ route('dosen-pa.verifikasi.index') }}">
                📝 Verifikasi Aktivitas
            </a>

            <a href="{{ route('dosen-pa.prestasi.index') }}">
                🏆 Monitoring Prestasi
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
                <h2>Monitoring Aktivitas</h2>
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
                <span class="welcome-label">PEMANTAUAN AKTIVITAS</span>

                <h1>Perkembangan Aktivitas Mahasiswa 📚</h1>

                <p>
                    Pantau berbagai kegiatan dan pengalaman yang telah
                    didokumentasikan oleh mahasiswa bimbinganmu.
                </p>
            </div>

            <div class="welcome-decoration">📊</div>
        </section>

        <section class="summary-section">

            <div class="summary-card">
                <div class="summary-icon">📚</div>
                <div>
                    <p>Total Aktivitas</p>
                    <h2>{{ $aktivitas->count() }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">⏳</div>
                <div>
                    <p>Menunggu Verifikasi</p>
                    <h2>{{ $aktivitas->where('status', 'menunggu')->count() }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">✅</div>
                <div>
                    <p>Terverifikasi</p>
                    <h2>{{ $aktivitas->where('status', 'terverifikasi')->count() }}</h2>
                </div>
            </div>

        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">DATA AKTIVITAS</span>

                    <h2>Seluruh Aktivitas Mahasiswa</h2>

                    <p>
                        Daftar aktivitas yang telah dicatat oleh mahasiswa bimbingan.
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
                            <th>Kategori</th>
                            <th>Penyelenggara</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($aktivitas as $index => $item)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>
                                        {{ $item->mahasiswa->name ?? 'Mahasiswa tidak ditemukan' }}
                                    </strong>
                                </td>

                                <td>{{ $item->nama_aktivitas }}</td>

                                <td>{{ $item->kategori }}</td>

                                <td>{{ $item->penyelenggara ?? '-' }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                                </td>

                                <td>
                                    <span class="status-badge">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('dosen-pa.monitoring.detail', $item->id) }}" class="btn-verifikasi">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty-data">
                                    Belum ada aktivitas yang dicatat oleh mahasiswa bimbingan.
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
