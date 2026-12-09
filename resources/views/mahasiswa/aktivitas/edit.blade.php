
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Aktivitas | SIMAP</title>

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
                <h2>Edit Aktivitas</h2>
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

                    <h1>Edit Informasi Aktivitas</h1>

                    <p>
                        Perbarui informasi kegiatan yang sudah kamu dokumentasikan.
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

                @if($aktivitas->status === 'ditolak')
                    <div class="alert-success" style="background: #FDECEC; color: #A33A3A; margin-bottom: 20px;">
                        <strong>Aktivitas ini ditolak oleh Dosen PA.</strong>
                            <p>Silakan perbaiki informasi atau bukti aktivitas, kemudian simpan perubahan untuk mengirimkannya kembali ke Dosen PA.</p>
                    </div>
                @endif

                <div class="activity-list-heading">
                    <h2>Informasi Aktivitas</h2>
                    <p>Ubah bagian yang ingin kamu perbarui.</p>
                </div>

                <form action="{{ route('mahasiswa.aktivitas.update', $aktivitas->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="activity-form-grid">

                        <div class="activity-form-group">
                            <label for="nama_aktivitas">Nama Aktivitas </label>

                            <input type="text" id="nama_aktivitas" name="nama_aktivitas" value="{{ old('nama_aktivitas', $aktivitas->nama_aktivitas) }}" required>
                        </div>

                        <div class="activity-form-group">
                            <label for="kategori">Kategori Aktivitas </label>

                            <select id="kategori" name="kategori" required>
                                <option value="">Pilih kategori</option>

                                @foreach (['Akademik', 'Organisasi', 'Kepanitiaan', 'Kompetisi', 'Pengabdian', 'Lainnya'] as $kategori)
                                    <option value="{{ $kategori }}"
                                        {{ old('kategori', $aktivitas->kategori) == $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="activity-form-group">
                            <label for="tingkat">Tingkat Kegiatan</label>

                            <select id="tingkat" name="tingkat">
                                <option value="">Pilih tingkat</option>

                                @foreach (['Program Studi', 'Universitas', 'Regional', 'Nasional', 'Internasional'] as $tingkat)
                                    <option value="{{ $tingkat }}"
                                        {{ old('tingkat', $aktivitas->tingkat) == $tingkat ? 'selected' : '' }}>
                                        {{ $tingkat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="activity-form-group">
                            <label for="penyelenggara">Penyelenggara</label>

                            <input type="text" id="penyelenggara" name="penyelenggara" value="{{ old('penyelenggara', $aktivitas->penyelenggara) }}" placeholder="Nama penyelenggara">
                        </div>

                        <div class="activity-form-group">
                            <label for="tanggal_mulai">Tanggal Mulai *</label>

                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $aktivitas->tanggal_mulai) }}" required>
                        </div>

                        <div class="activity-form-group">
                            <label for="tanggal_selesai">Tanggal Selesai</label>

                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $aktivitas->tanggal_selesai) }}">
                        </div>

                        <div class="activity-form-group full-width">
                            <label for="deskripsi">Deskripsi Aktivitas</label>

                            <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Ceritakan aktivitas yang kamu ikuti...">{{ old('deskripsi', $aktivitas->deskripsi) }}</textarea>
                        </div>

                        <div class="activity-form-group full-width">
                            <label for="bukti">Bukti Aktivitas</label>

                            @if($aktivitas->bukti)
                                <small>
                                    Bukti saat ini:
                                    <a href="{{ asset('storage/' . $aktivitas->bukti) }}" target="_blank">
                                        Lihat bukti sebelumnya
                                    </a>
                                </small>
                            @endif

                            <input type="file" id="bukti" name="bukti" accept=".jpg,.jpeg,.png,.pdf">

                            <small>Kosongkan jika tidak ingin mengganti bukti. Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.</small>
                        </div>

                    </div>

                    <div class="activity-form-actions">

                        <a href="{{ route('mahasiswa.aktivitas.index') }}" class="btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="btn-add-activity">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
