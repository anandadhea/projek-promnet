<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Monitoring Prestasi | SIMAP</title>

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

            <a href="{{ route('dosen-pa.monitoring.index') }}">
                📚 Monitoring Aktivitas
            </a>

            <a href="{{ route('dosen-pa.prestasi.index') }}" class="active">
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
                <h2>Monitoring Prestasi</h2>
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
                <span class="welcome-label">PEMANTAUAN PRESTASI</span>

                <h1>Perkembangan Prestasi Mahasiswa 🏆</h1>

                <p>
                    Pantau berbagai pencapaian dan penghargaan yang telah
                    diraih oleh mahasiswa bimbinganmu.
                </p>
            </div>

            <div class="welcome-decoration">🏆</div>
        </section>

        <section class="summary-section">

            <div class="summary-card">
                <div class="summary-icon">🏆</div>
                <div>
                    <p>Total Prestasi</p>
                    <h2>{{ $prestasi->count() }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">⏳</div>
                <div>
                    <p>Menunggu Verifikasi</p>
                    <h2>{{ $prestasi->where('status', 'menunggu')->count() }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">✅</div>
                <div>
                    <p>Terverifikasi</p>
                    <h2>{{ $prestasi->where('status', 'terverifikasi')->count() }}</h2>
                </div>
            </div>

        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">DATA PRESTASI</span>

                    <h2>Seluruh Prestasi Mahasiswa</h2>

                    <p>
                        Daftar prestasi yang telah dicatat oleh mahasiswa bimbingan.
                    </p>
                </div>
            </div>

            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Nama Prestasi</th>
                            <th>Jenis</th>
                            <th>Tingkat</th>
                            <th>Peringkat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($prestasi as $index => $item)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>
                                        {{ $item->mahasiswa->name ?? 'Mahasiswa tidak ditemukan' }}
                                    </strong>
                                </td>

                                <td>{{ $item->nama_prestasi }}</td>

                                <td>{{ $item->jenis }}</td>

                                <td>{{ $item->tingkat ?? '-' }}</td>

                                <td>{{ $item->peringkat ?? '-' }}</td>

                                <td>
                                    {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}
                                </td>

                                <td>
                                    <span class="status-badge">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('dosen-pa.prestasi.detail', $item->id) }}" class="btn-verifikasi">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty-data">
                                    Belum ada prestasi yang dicatat oleh mahasiswa bimbingan.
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
