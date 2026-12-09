<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Aktivitas | SIMAP</title>

    @vite(['resources/css/mahasiswa.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">

        <div class="sidebar-brand">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo KMK UPI">

            <div>
                <h1>SIMAP</h1>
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

            <a href="{{ route('mahasiswa.aktivitas.index') }}" class="menu-link active">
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

             <a href="{{ route('mahasiswa.catatan.index') }}" class="menu-link">
                <span>📋</span>
                 Catatan Bimbingan
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <span>↪️</span>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <p class="page-label">Halaman Mahasiswa</p>
                <h2>Detail Aktivitas</h2>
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

        <section class="page-content">

            <div class="activity-heading">

                <div>
                    <span class="section-eyebrow">DOKUMENTASI PERJALANAN</span>

                    <h1>Detail Aktivitas</h1>

                    <p>
                        Informasi lengkap mengenai aktivitas yang telah kamu dokumentasikan.
                    </p>
                </div>

            </div>

            <div class="activity-list-section">

                <div class="activity-list-heading">
                    <h2>{{ $aktivitas->nama_aktivitas }}</h2>

                    <p>
                        {{ $aktivitas->penyelenggara ?? 'Penyelenggara tidak dicantumkan' }}
                    </p>
                </div>

                <div class="activity-detail-grid">

                    <div class="activity-detail-item">
                        <span>Kategori</span>
                        <strong>{{ $aktivitas->kategori }}</strong>
                    </div>

                    <div class="activity-detail-item">
                        <span>Tingkat Kegiatan</span>
                        <strong>{{ $aktivitas->tingkat ?? '-' }}</strong>
                    </div>

                    <div class="activity-detail-item">
                        <span>Tanggal Mulai</span>
                        <strong>{{ \Carbon\Carbon::parse($aktivitas->tanggal_mulai)->format('d F Y') }}</strong>
                    </div>

                    <div class="activity-detail-item">
                        <span>Tanggal Selesai</span>
                        <strong>
                            {{ $aktivitas->tanggal_selesai
                                ? \Carbon\Carbon::parse($aktivitas->tanggal_selesai)->format('d F Y')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="activity-detail-item">
                        <span>Status Verifikasi</span>
                        <strong>
                            <span class="activity-status status-{{ $aktivitas->status }}">
                                {{ ucfirst($aktivitas->status) }}
                            </span>
                        </strong>
                    </div>

                    @if($aktivitas->status === 'ditolak' && $aktivitas->alasan_penolakan)
                        <div class="activity-detail-item full-width">
                            <span>Alasan Penolakan</span>
                                <p>{{ $aktivitas->alasan_penolakan }}</p>
                        </div>
                    @endif

                    <div class="activity-detail-item full-width">
                        <span>Deskripsi Aktivitas</span>
                        <p>
                            {{ $aktivitas->deskripsi ?? 'Belum ada deskripsi aktivitas.' }}
                        </p>
                    </div>

                    <div class="activity-detail-item full-width">
                        <span>Bukti Aktivitas</span>

                        @if($aktivitas->bukti)
                            <a href="{{ asset('storage/' . $aktivitas->bukti) }}"
                               target="_blank"
                               class="activity-proof-link">
                                📎 Lihat Bukti Aktivitas
                            </a>
                        @else
                            <p>Belum ada bukti aktivitas yang diunggah.</p>
                        @endif
                    </div>

                </div>

                <div class="activity-form-actions">

                    <a href="{{ route('mahasiswa.aktivitas.index') }}" class="btn-cancel">
                        Kembali
                    </a>

                    <a href="{{ route('mahasiswa.aktivitas.edit', $aktivitas->id) }}"
                       class="btn-add-activity">
                        Edit Aktivitas
                    </a>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
