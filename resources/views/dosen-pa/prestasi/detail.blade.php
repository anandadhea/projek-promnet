<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Prestasi | SIMAP</title>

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

            <a href="{{ route('dosen-pa.dashboard') }}">🏡 Dashboard</a>

            <a href="{{ route('dosen-pa.mahasiswa.index') }}">👥 Mahasiswa Bimbingan</a>

            <a href="{{ route('dosen-pa.monitoring.index') }}">📚 Monitoring Aktivitas</a>

            <a href="{{ route('dosen-pa.prestasi.index') }}" class="active">🏆 Monitoring Prestasi</a>

            <a href="{{ route('dosen-pa.verifikasi.index') }}">📝 Verifikasi Aktivitas</a>

            <a href="{{ route('dosen-pa.catatan.index') }}">📋 Catatan Bimbingan</a>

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
                <h2>Detail Prestasi</h2>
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
                <span class="welcome-label">INFORMASI PRESTASI</span>

                <h1>Detail Pencapaian Mahasiswa 🏆</h1>

                <p>
                    Informasi lengkap mengenai prestasi yang telah diraih
                    oleh mahasiswa bimbingan.
                </p>
            </div>

            <div class="welcome-decoration">🏆</div>
        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">DETAIL PRESTASI</span>
                    <h2>{{ $prestasi->nama_prestasi }}</h2>
                    <p>Informasi prestasi mahasiswa yang telah dicatat di SIMAP.</p>
                </div>
            </div>

            <div class="table-container detail-aktivitas">

                <table>
                    <tbody>
                        <tr>
                            <th>Nama Mahasiswa</th>
                            <td>{{ $prestasi->mahasiswa->name ?? 'Mahasiswa tidak ditemukan' }}</td>
                        </tr>

                        <tr>
                            <th>Nama Prestasi</th>
                            <td>{{ $prestasi->nama_prestasi }}</td>
                        </tr>

                        <tr>
                            <th>Jenis Prestasi</th>
                            <td>{{ $prestasi->jenis }}</td>
                        </tr>

                        <tr>
                            <th>Tingkat</th>
                            <td>{{ $prestasi->tingkat ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Peringkat</th>
                            <td>{{ $prestasi->peringkat ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Penyelenggara</th>
                            <td>{{ $prestasi->penyelenggara ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal</th>
                            <td>
                                {{ $prestasi->tanggal ? \Carbon\Carbon::parse($prestasi->tanggal)->format('d F Y') : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="status-badge">
                                    {{ ucfirst($prestasi->status) }}
                                </span>
                            </td>
                        </tr>

                        @if($prestasi->status === 'ditolak' && $prestasi->alasan_penolakan)
                            <tr>
                                <th>Alasan Penolakan</th>
                                <td>{{ $prestasi->alasan_penolakan }}</td>
                            </tr>
                        @endif

                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $prestasi->deskripsi ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Bukti Prestasi</th>
                            <td>
                                @if($prestasi->bukti)
                                    <a href="{{ asset('storage/' . $prestasi->bukti) }}" target="_blank" class="btn-verifikasi">
                                        Lihat Bukti Prestasi
                                    </a>
                                @else
                                    Belum ada bukti prestasi.
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>

            <div class="detail-actions" style="display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap;">

                <a href="{{ route('dosen-pa.prestasi.index') }}" class="btn-verifikasi">
                    ← Kembali ke Monitoring Prestasi
                </a>

                @if($prestasi->status === 'menunggu')

                    <form action="{{ route('dosen-pa.prestasi.verifikasi', $prestasi->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn-verifikasi">
                            ✓ Verifikasi Prestasi
                        </button>
                    </form>

                    <form action="{{ route('dosen-pa.prestasi.tolak', $prestasi->id) }}"
                          method="POST" class="form-penolakan">

                        @csrf
                        @method('PATCH')

                        <label for="alasan_penolakan">Alasan Penolakan</label>

                        <textarea
                            name="alasan_penolakan"
                            id="alasan_penolakan"
                            rows="4"
                            maxlength="1000"
                            placeholder="Tuliskan alasan prestasi ditolak..."
                            required></textarea>

                        <button type="submit" class="btn-tolak">
                            ✕ Tolak Prestasi
                        </button>
                    </form>

                @endif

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
