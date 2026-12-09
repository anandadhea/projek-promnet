<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Aktivitas | SIMAP</title>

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

            <a href="{{ route('dosen-pa.mahasiswa.index') }}">
                👥 Mahasiswa Bimbingan
            </a>

            <a href="{{ route('dosen-pa.monitoring.index') }}" class="active">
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
                <h2>Detail Aktivitas</h2>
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
                <span class="welcome-label">INFORMASI AKTIVITAS</span>

                <h1>Detail Aktivitas Mahasiswa 📚</h1>

                <p>
                    Informasi lengkap kegiatan yang telah didokumentasikan
                    oleh mahasiswa bimbingan.
                </p>
            </div>

            <div class="welcome-decoration">📋</div>
        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">DATA KEGIATAN</span>
                    <h2>{{ $aktivitas->nama_aktivitas }}</h2>
                    <p>Informasi aktivitas mahasiswa.</p>
                </div>
            </div>

            <div class="table-container detail-aktivitas">

                <table>
                    <tbody>
                        <tr>
                            <th>Nama Mahasiswa</th>
                            <td>{{ $aktivitas->mahasiswa->name }}</td>
                        </tr>

                        <tr>
                            <th>Email Mahasiswa</th>
                            <td>{{ $aktivitas->mahasiswa->email }}</td>
                        </tr>

                        <tr>
                            <th>Nama Aktivitas</th>
                            <td>{{ $aktivitas->nama_aktivitas }}</td>
                        </tr>

                        <tr>
                            <th>Kategori</th>
                            <td>{{ $aktivitas->kategori }}</td>
                        </tr>

                        <tr>
                            <th>Tingkat</th>
                            <td>{{ $aktivitas->tingkat ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Penyelenggara</th>
                            <td>{{ $aktivitas->penyelenggara ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Mulai</th>
                            <td>
                                {{ \Carbon\Carbon::parse($aktivitas->tanggal_mulai)->format('d/m/Y') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Tanggal Selesai</th>
                            <td>
                                {{ $aktivitas->tanggal_selesai
                                    ? \Carbon\Carbon::parse($aktivitas->tanggal_selesai)->format('d/m/Y')
                                    : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $aktivitas->deskripsi ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="status-badge">
                                    {{ ucfirst($aktivitas->status) }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Bukti Aktivitas</th>
                            <td>
                                @if($aktivitas->bukti)
                                    <a href="{{ asset('storage/' . $aktivitas->bukti) }}"
                                       target="_blank">
                                        Lihat Bukti Aktivitas
                                    </a>
                                @else
                                    Belum ada bukti aktivitas.
                                @endif
                            </td>
                        </tr>

                        @if($aktivitas->status === 'ditolak')
                            <tr>
                                <th>Alasan Penolakan</th>
                                <td>
                                    {{ $aktivitas->alasan_penolakan ?? '-' }}
                                </td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </div>

            <div class="detail-actions" style="display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap;">

                <a href="{{ route('dosen-pa.monitoring.index') }}"
                   class="btn-verifikasi">
                    ← Kembali ke Monitoring
                </a>

                @if($aktivitas->status === 'menunggu')

                    <form action="{{ route('dosen-pa.aktivitas.verifikasi', $aktivitas->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn-verifikasi">
                            ✓ Verifikasi Aktivitas
                        </button>
                    </form>

                    <form action="{{ route('dosen-pa.aktivitas.tolak', $aktivitas->id) }}"
                          method="POST"
                          class="form-penolakan">

                        @csrf
                        @method('PATCH')

                        <label for="alasan_penolakan">
                            Alasan Penolakan
                        </label>

                        <textarea
                            name="alasan_penolakan"
                            id="alasan_penolakan"
                            rows="4"
                            maxlength="1000"
                            placeholder="Tuliskan alasan aktivitas ditolak..."
                            required
                        ></textarea>

                        <button type="submit" class="btn-tolak">
                            ✕ Tolak Aktivitas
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
