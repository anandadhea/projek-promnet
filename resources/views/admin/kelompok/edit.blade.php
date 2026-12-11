<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelompok Mabim | SIMAP</title>
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('gambar/logo-kmk.png') }}" alt="Logo KMK">
            <h2>SIMAP</h2>
            <p>Sistem Informasi Aktivitas Mahasiswa</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}">🏡 Dashboard</a>
            <a href="{{ route('admin.mahasiswa.index') }}">🎓 Kelola Data Mahasiswa</a>
            <a href="{{ route('admin.dosen.index') }}">👨‍🏫 Kelola Data Dosen</a>
            <a href="{{ route('admin.akun.index') }}">👤 Kelola Akun Pengguna</a>
            <a href="{{ route('admin.kelompok.index') }}" class="active">👥 Kelompok Mabim</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link logout-button">↪️ Keluar</button>
            </form>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="topbar-subtitle">
                    Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
                </p>
                <h1>Edit Kelompok Mabim</h1>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">🛠️</div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </header>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <h2>Perbarui Data Kelompok</h2>
                    <p>Ubah nama kelompok atau dosen pembimbing akademik.</p>
                </div>
            </div>

            <form action="{{ route('admin.kelompok.update', $kelompok->id) }}" method="POST" class="form-mahasiswa">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_kelompok">Nama Kelompok</label>
                    <input
                        type="text"
                        id="nama_kelompok"
                        name="nama_kelompok"
                        value="{{ old('nama_kelompok', $kelompok->nama_kelompok) }}"
                        required
                    >

                    @error('nama_kelompok')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="dosen_pa_id">Dosen Pembimbing Akademik</label>
                    <select id="dosen_pa_id" name="dosen_pa_id" required>
                        <option value="">Pilih Dosen PA</option>

                        @foreach($dosen as $item)
                            <option value="{{ $item->id }}"
                                {{ old('dosen_pa_id', $kelompok->dosen_pa_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('dosen_pa_id')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.kelompok.index') }}" class="btn-batal">
                        Batal
                    </a>

                    <button type="submit" class="btn-simpan">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>

    </main>
</div>

</body>
</html>
