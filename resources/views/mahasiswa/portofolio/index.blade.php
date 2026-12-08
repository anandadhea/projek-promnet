<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Mahasiswa - SIMAP</title>

    @vite(['resources/css/mahasiswa.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">

        <div class="sidebar-brand">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo Kemakom">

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

            <a href="{{ route('mahasiswa.prestasi.index') }}" class="menu-link">
                <span>🏆</span>
                Prestasi Saya
            </a>

            <a href="{{ route('mahasiswa.portofolio.index') }}"
               class="menu-link active">
                <span>🎓</span>
                Portofolio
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
                <h2>Portofolio Saya</h2>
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

            <div class="portfolio-hero">

                <div class="portfolio-hero-content">

                    <span class="portfolio-eyebrow">
                        PERSONAL STUDENT PORTFOLIO
                    </span>

                    <h1>Portofolio Mahasiswa</h1>

                    <p>
                        Dokumentasi perjalanan, pengalaman, dan pencapaian
                        selama menjadi mahasiswa.
                    </p>

                </div>

                <div class="portfolio-hero-icon">
                    🎓
                </div>

            </div>

            <div class="portfolio-profile">

                <div class="portfolio-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="portfolio-profile-info">

                    <span>PORTOFOLIO MILIK</span>

                    <h2>{{ Auth::user()->name }}</h2>

                    <p>{{ Auth::user()->email }}</p>

                </div>

                <div class="portfolio-member-status">
                    <span>●</span>
                    Mahasiswa Aktif
                </div>

            </div>

            <!-- RINGKASAN -->
            <div class="portfolio-summary">

                <div class="portfolio-summary-card">
                    <span>📚</span>

                    <div>
                        <p>Total Aktivitas</p>
                        <h3>{{ $aktivitas->count() }}</h3>
                    </div>
                </div>

                <div class="portfolio-summary-card">
                    <span>🏆</span>

                    <div>
                        <p>Total Prestasi</p>
                        <h3>{{ $prestasi->count() }}</h3>
                    </div>
                </div>

                <div class="portfolio-summary-card">
                    <span>📁</span>

                    <div>
                        <p>Total Dokumentasi</p>
                        <h3>
                            {{ $aktivitas->whereNotNull('bukti')->count() + $prestasi->whereNotNull('bukti')->count() }}
                        </h3>
                    </div>
                </div>

            </div>

            <!-- DAFTAR AKTIVITAS -->
            <div class="portfolio-section">

                <div class="portfolio-section-heading">

                    <div>
                        <span>01 — PENGALAMAN</span>
                        <h2>Riwayat Aktivitas</h2>
                        <p>Berbagai kegiatan dan pengalaman mahasiswa.</p>
                    </div>

                    <a href="{{ route('mahasiswa.aktivitas.index') }}">
                        Lihat Semua →
                    </a>

                </div>

                @if($aktivitas->count() > 0)

                    <div class="portfolio-list">

                        @foreach($aktivitas as $item)

                            <div class="portfolio-item">

                                <div class="portfolio-item-icon">
                                    📚
                                </div>

                                <div class="portfolio-item-content">

                                    <h3>{{ $item->nama_aktivitas }}</h3>

                                    <p>
                                        {{ $item->kategori }}
                                        @if($item->tingkat)
                                            · {{ $item->tingkat }}
                                        @endif
                                    </p>

                                    <small>
                                        {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                                    </small>

                                </div>

                                <a href="{{ route('mahasiswa.aktivitas.show', $item->id) }}">
                                    Detail
                                </a>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="portfolio-empty">
                        <span>📚</span>
                        <h3>Belum Ada Aktivitas</h3>
                        <p>Aktivitas yang kamu tambahkan akan muncul di sini.</p>
                    </div>

                @endif

            </div>

            <div class="portfolio-section">

                <div class="portfolio-section-heading">

                    <div>
                        <span>02 — PENCAPAIAN</span>
                        <h2>Prestasi dan Penghargaan</h2>
                        <p>Daftar pencapaian yang berhasil diraih.</p>
                    </div>

                    <a href="{{ route('mahasiswa.prestasi.index') }}">
                        Lihat Semua →
                    </a>

                </div>

                @if($prestasi->count() > 0)

                    <div class="portfolio-list">

                        @foreach($prestasi as $item)

                            <div class="portfolio-item">

                                <div class="portfolio-item-icon">
                                    🏆
                                </div>

                                <div class="portfolio-item-content">

                                    <h3>{{ $item->nama_prestasi }}</h3>

                                    <p>
                                        {{ $item->jenis }}
                                        @if($item->tingkat)
                                            · {{ $item->tingkat }}
                                        @endif
                                    </p>

                                    <small>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                    </small>

                                </div>

                                <a href="{{ route('mahasiswa.prestasi.show', $item->id) }}">
                                    Detail
                                </a>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="portfolio-empty">
                        <span>🏆</span>
                        <h3>Belum Ada Prestasi</h3>
                        <p>Prestasi yang kamu tambahkan akan muncul di sini.</p>
                    </div>

                @endif

            </div>

            <div class="portfolio-footer">
                <p>SIMAP — Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa</p>
                <span>Portofolio digital mahasiswa</span>
            </div>

        </section>

    </main>

</div>

</body>
</html>
