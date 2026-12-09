<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Aktivitas | SIMAP</title>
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
            <a href="{{ route('dosen-pa.dashboard') }}">🏡 Dashboard</a>
            <a href="{{ route('dosen-pa.mahasiswa.index') }}">👥 Mahasiswa Bimbingan</a>
            <a href="{{ route('dosen-pa.monitoring.index') }}">📚 Monitoring Aktivitas</a>
            <a href="{{ route('dosen-pa.prestasi.index') }}">🏆 Monitoring Prestasi</a>
            <a href="{{ route('dosen-pa.verifikasi.index') }}" class="active">📝 Verifikasi Aktivitas</a>
            <a href="{{ route('dosen-pa.catatan.index') }}">📋 Catatan Bimbingan</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link logout-button">↪️ Keluar</button>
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
                <h2>Verifikasi Aktivitas</h2>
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
                <span class="welcome-label">PENGELOLAAN AKTIVITAS</span>
                <h1>Verifikasi Aktivitas Mahasiswa 📝</h1>
                <p>
                    Periksa aktivitas mahasiswa bimbingan dan berikan
                    persetujuan atau penolakan berdasarkan bukti yang dikirimkan.
                </p>
            </div>
            <div class="welcome-decoration">✓</div>
        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">MENUNGGU PERSETUJUAN</span>
                    <h2>Daftar Aktivitas</h2>
                    <p>Aktivitas yang belum diproses oleh dosen PA.</p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Nama Aktivitas</th>
                            <th>Kategori</th>
                            <th>Tanggal Mulai</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($aktivitas as $item)
                            <tr>
                                <td>{{ $item->mahasiswa->name }}</td>
                                <td>{{ $item->nama_aktivitas }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                                </td>
                                <td>
                                    @if($item->bukti)
                                        <a href="{{ asset('storage/' . $item->bukti) }}" target="_blank">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        Belum ada
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('dosen-pa.monitoring.detail', $item->id) }}"
                                       class="btn-verifikasi">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center;">
                                    Belum ada aktivitas yang menunggu verifikasi.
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
