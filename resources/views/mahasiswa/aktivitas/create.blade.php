<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Aktivitas</title>
     @vite(['resources/css/mahasiswa.css', 'resources/js/app.js'])
</head>
<body>

    <div class="dashboard-container">
        <aside class="sidebar">

            <div class="sidebar-brand">
                <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo Kemakom">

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
                        <span>↪️<</span>
                        Keluar
                    </button>
                </form>
            </div>

        </aside>

        <main class="main-content">
            <header class="topbar">

                <div>
                    <p class="page-label">Halaman Mahasiswa</p>
                    <h2>Tambah Aktivitas</h2>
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

                        <h1>Catat Aktivitas Baru</h1>

                        <p>
                            Lengkapi informasi kegiatan yang ingin kamu dokumentasikan selama mejadi mahasiswa.
                        </p>

                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert-success" style="background: #FDECEC; color: #A33A3A;">
                        <strong>Periksa kembali data yang kamu isi:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="activity-list-section">

                    <div class="activity-list-heading">
                        <h2>Informasi Aktivitas</h2>
                        <p>Isi formulir berikut sesuai dengan kegiatan yang kamu ikuti.</p>
                    </div>

                    <form action="{{ route('mahasiswa.aktivitas.store') }}" method="POST" enctype="multipart/form-data">
                    
                    @csrf

                    <div class="activity-form-group">
                        <label for="nama_aktivitas">Nama Aktivitas </label>
                        <input type="text" id="nama_aktivitas" name="nama_aktivitas" value="{{ old('nama_aktivitas') }}" placeholder="Contoh: Seminar Nasional Teknologi" required>
                    </div>

                    <div class="activity-form-group">
                        <label for="kategori">Kategori Aktivitas </label>
                        <select id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            @foreach (['Akademik', 'Organisasi', 'Kepanitiaan', 'Kompetisi', 'Pengabdian', 'Lainnya'] as $kategori)
                                <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="activity-form-group">
                        <label for="tingkat">Tingkat Kegiatan</label>
                        <select id="tingkat" name="tingkat">
                            <option value="">Pilih Tingkat</option>
                            @foreach (['Program Studi', 'Universitas', 'Regional', 'Nasional', 'Internasional'] as $tingkat)
                                <option value="{{ $tingkat }}" {{ old('tingkat') == $tingkat ? 'selected' : '' }}>{{ $tingkat }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="activity-form-group">
                        <label for="penyelenggara">Penyelenggara</label>
                        <input type="text" id="penyelenggara" name="penyelenggara" value="{{ old('penyelenggara') }}" placeholder="Nama penyelenggara kegiatan">
                    </div>

                    <div class="activity-form-group">
                        <label for="tanggal_mulai">Tanggal Mulai </label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>
                    </div>

                    <div class="activity-form-group">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}">
                    </div>

                    <div class="activity-form-group">
                        <label for="deskripsi">Deskripsi Aktivitas</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Ceritakan secara singkat aktivitas yang kamu ikuti...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="activity-form-group full-width">
                        <label for="bukti">Bukti Aktivitas/Kegiatan</label>
                        <input type="file" id="bukti" name="bukti" accept=".jpg,.jpeg,.png,.pdf">

                        <small>Format yang didukung: JPG, JPEG, PNG, dan PDF. Maksimal 2 MB.</small>
                    </div>
                </div>

                <div class="activity-form-actions">
                    <a href="{{ route('mahasiswa.aktivitas.index') }}" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-add-activity">
                        Simpan Aktivitas
                    </button>
                </div>

            </form>
    
            </div>
        </section>
        </main>
    </div>
    
</body>
</html>