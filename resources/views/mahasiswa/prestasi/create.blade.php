<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Tambah Prestasi | SIMAP</title>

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
                    <h2>Tambah Prestasi</h2>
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

                    <h3>Formulir Prestasi</h3>

                    <p>
                        Lengkapi informasi prestasi yang pernah kamu raih
                        selama menjadi mahasiswa.
                    </p>

                </div>

                <form action="{{ route('mahasiswa.prestasi.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="prestasi-form">

                    @csrf

                    <div class="prestasi-field full">

                        <label>Nama Prestasi </label>

                        <input type="text"
                               name="nama_prestasi"
                               value="{{ old('nama_prestasi') }}"
                               placeholder="Contoh: Juara 1 Lomba Web Design"
                               required>

                        @error('nama_prestasi')
                            <span class="prestasi-error">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="prestasi-field">

                        <label>Jenis Prestasi </label>

                        <select name="jenis" required>
                            <option value="">Pilih jenis prestasi</option>

                            <option value="Akademik"
                                {{ old('jenis') == 'Akademik' ? 'selected' : '' }}>
                                Akademik
                            </option>

                            <option value="Nonakademik"
                                {{ old('jenis') == 'Nonakademik' ? 'selected' : '' }}>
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
                                    {{ old('tingkat') == $tingkat ? 'selected' : '' }}>
                                    {{ $tingkat }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="prestasi-field">

                        <label>Peringkat atau Pencapaian</label>

                        <input type="text"
                               name="peringkat"
                               value="{{ old('peringkat') }}"
                               placeholder="Contoh: Juara 1, Finalis, Best Presenter">

                    </div>

                    <div class="prestasi-field">

                        <label>Penyelenggara</label>

                        <input type="text"
                               name="penyelenggara"
                               value="{{ old('penyelenggara') }}"
                               placeholder="Nama penyelenggara">

                    </div>

                    <div class="prestasi-field full">

                        <label>Tanggal Memperoleh Prestasi </label>

                        <input type="date"
                               name="tanggal"
                               value="{{ old('tanggal') }}"
                               required>

                        @error('tanggal')
                            <span class="prestasi-error">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="prestasi-field full">

                        <label>Deskripsi</label>

                        <textarea name="deskripsi"
                                  placeholder="Ceritakan secara singkat mengenai prestasi yang kamu raih...">{{ old('deskripsi') }}</textarea>

                    </div>

                    <div class="prestasi-field full">

                        <label>Bukti Prestasi</label>

                        <input type="file"
                               name="bukti"
                               accept=".jpg,.jpeg,.png,.pdf">

                        <small>
                            Format JPG, JPEG, PNG, atau PDF.
                            Maksimal ukuran file 2 MB.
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
                            Simpan Prestasi
                        </button>

                    </div>

                </form>

            </section>

        </main>

   
    </div>

    @if(session('success'))
        <div class="success-overlay" id="successOverlay">
            <div class="success-modal">
                <div class="success-icon">✓</div>

                <h3>Berhasil!</h3>

                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const overlay = document.getElementById('successOverlay');

            if (overlay) {
                setTimeout(function () {
                    overlay.style.transition = 'opacity 0.3s ease';
                    overlay.style.opacity = '0';

                    setTimeout(function () {
                        overlay.remove();
                    }, 300);

                }, 2500);
            }

        });
    </script>

</body>
</html>
