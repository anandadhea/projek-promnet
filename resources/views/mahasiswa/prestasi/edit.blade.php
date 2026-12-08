<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Edit Prestasi | SIMAP</title>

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

                <a href="{{ route('mahasiswa.prestasi.index') }}" class="menu-link active">
                    <span>🏆</span>
                    Prestasi Saya
                </a>

                <a href="{{ route('mahasiswa.portofolio.index') }}" class="menu-link {{ request()->routeIs('mahasiswa.portofolio.*') ? 'active' : '' }}">
                    <span>🎓</span>
                    Portofolio
                </a>

                <a href="{{ route('mahasiswa.catatan.index') }}">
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
                    <h2>Edit Prestasi</h2>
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
                    <h3>Perbarui Data Prestasi</h3>
                    <p>Ubah informasi prestasi yang sudah kamu masukkan.</p>
                </div>

                <form action="{{ route('mahasiswa.prestasi.update', $prestasi->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="prestasi-form">

                    @csrf
                    @method('PUT')

                    <div class="prestasi-field full">
                        <label>Nama Prestasi *</label>

                        <input type="text"
                               name="nama_prestasi"
                               value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}"
                               required>

                        @error('nama_prestasi')
                            <span class="prestasi-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="prestasi-field">
                        <label>Jenis Prestasi *</label>

                        <select name="jenis" required>
                            <option value="">Pilih jenis prestasi</option>

                            <option value="Akademik"
                                {{ old('jenis', $prestasi->jenis) == 'Akademik' ? 'selected' : '' }}>
                                Akademik
                            </option>

                            <option value="Nonakademik"
                                {{ old('jenis', $prestasi->jenis) == 'Nonakademik' ? 'selected' : '' }}>
                                Nonakademik
                            </option>
                        </select>

                        @error('jenis')
                            <span class="prestasi-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="prestasi-field">
                        <label>Tingkat Prestasi</label>

                        <select name="tingkat">
                            <option value="">Pilih tingkat prestasi</option>

                            @foreach(['Program Studi', 'Universitas', 'Regional', 'Nasional', 'Internasional'] as $tingkat)
                                <option value="{{ $tingkat }}"
                                    {{ old('tingkat', $prestasi->tingkat) == $tingkat ? 'selected' : '' }}>
                                    {{ $tingkat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="prestasi-field">
                        <label>Peringkat atau Pencapaian</label>

                        <input type="text"
                               name="peringkat"
                               value="{{ old('peringkat', $prestasi->peringkat) }}"
                               placeholder="Contoh: Juara 1, Finalis">
                    </div>

                    <div class="prestasi-field">
                        <label>Penyelenggara</label>

                        <input type="text"
                               name="penyelenggara"
                               value="{{ old('penyelenggara', $prestasi->penyelenggara) }}"
                               placeholder="Nama penyelenggara">
                    </div>

                    <div class="prestasi-field full">
                        <label>Tanggal Memperoleh Prestasi *</label>

                        <input type="date"
                               name="tanggal"
                               value="{{ old('tanggal', $prestasi->tanggal) }}"
                               required>

                        @error('tanggal')
                            <span class="prestasi-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="prestasi-field full">
                        <label>Deskripsi</label>

                        <textarea name="deskripsi"
                                  placeholder="Ceritakan mengenai prestasi yang kamu raih...">{{ old('deskripsi', $prestasi->deskripsi) }}</textarea>
                    </div>

                    <div class="prestasi-field full">
                        <label>Bukti Prestasi</label>

                        @if($prestasi->bukti)
                            <small>
                                Bukti saat ini:
                                <a href="{{ asset('storage/' . $prestasi->bukti) }}"
                                   target="_blank">
                                    Lihat bukti prestasi
                                </a>
                            </small>
                        @endif

                        <input type="file"
                               name="bukti"
                               accept=".jpg,.jpeg,.png,.pdf">

                        <small>
                            Kosongkan jika tidak ingin mengganti bukti.
                            Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                        </small>

                        @error('bukti')
                            <span class="prestasi-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="prestasi-form-actions">

                        <a href="{{ route('mahasiswa.prestasi.index') }}"
                           class="prestasi-btn prestasi-btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="prestasi-btn prestasi-btn-save">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </section>

        </main>

    </div>

</body>
</html>
