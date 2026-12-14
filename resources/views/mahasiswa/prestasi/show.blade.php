<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Detail Prestasi | SIMAP</title>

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

                <a href="{{ route('mahasiswa.aktivitas.index') }}" class="menu-link">
                    <span>📚</span>
                    Aktivitas Mahasiswa
                </a>

                <a href="{{ route('mahasiswa.prestasi.index') }}"
                   class="menu-link active">
                    <span>🏆</span>
                    Prestasi Saya
                </a>

                <a href="{{ route('mahasiswa.portofolio.index') }}" class="menu-link {{ request()->routeIs('mahasiswa.portofolio.*') ? 'active' : '' }}">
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
                    <h2>Detail Prestasi</h2>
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

            <section class="prestasi-form-section">

                <div class="prestasi-form-heading">

                    <h3>{{ $prestasi->nama_prestasi }}</h3>

                    <p>
                        Berikut adalah informasi lengkap prestasi yang telah kamu
                        dokumentasikan.
                    </p>

                </div>

                <div class="prestasi-detail-content">

                    <div class="prestasi-detail-item">
                        <label>Nama Prestasi</label>
                        <p>{{ $prestasi->nama_prestasi }}</p>
                    </div>

                    <div class="prestasi-detail-item">
                        <label>Jenis Prestasi</label>
                        <p>{{ $prestasi->jenis }}</p>
                    </div>

                    <div class="prestasi-detail-item">
                        <label>Tingkat Prestasi</label>
                        <p>{{ $prestasi->tingkat ?: '-' }}</p>
                    </div>

                    <div class="prestasi-detail-item">
                        <label>Peringkat atau Pencapaian</label>
                        <p>{{ $prestasi->peringkat ?: '-' }}</p>
                    </div>

                    <div class="prestasi-detail-item">
                        <label>Penyelenggara</label>
                        <p>{{ $prestasi->penyelenggara ?: '-' }}</p>
                    </div>

                    <div class="prestasi-detail-item">
                        <label>Tanggal Memperoleh Prestasi</label>
                        <p>{{ \Carbon\Carbon::parse($prestasi->tanggal)->translatedFormat('d F Y') }}</p>
                    </div>

                    <div class="prestasi-detail-item full">
                        <label>Deskripsi</label>
                        <p>{{ $prestasi->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="prestasi-detail-item full">
                        <label>Status Verifikasi</label>

                        <p>
                            @if($prestasi->status == 'menunggu')
                                Menunggu Verifikasi
                            @elseif($prestasi->status == 'diterima')
                                Diterima
                            @elseif($prestasi->status == 'ditolak')
                                Ditolak
                            @else
                                {{ ucfirst($prestasi->status) }}
                            @endif
                        </p>
                    </div>

                    <div class="prestasi-detail-item full">
                        <label>Bukti Prestasi</label>

                        @if($prestasi->bukti)
                            <a href="{{ asset('storage/' . $prestasi->bukti) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                Lihat Bukti Prestasi
                            </a>
                        @else
                            <p>Belum ada bukti yang diunggah.</p>
                        @endif
                    </div>

                </div>

                <div class="prestasi-form-actions">

                    <a href="{{ route('mahasiswa.prestasi.index') }}"
                       class="prestasi-btn prestasi-btn-cancel">
                        Kembali
                    </a>

                    <a href="{{ route('mahasiswa.prestasi.edit', $prestasi->id) }}"
                       class="prestasi-btn prestasi-btn-save">
                        Edit Prestasi
                    </a>

                </div>

            </section>

        </main>

    </div>

</body>
</html>
