<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen | SIMAP</title>
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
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
            <a href="{{ route('admin.dashboard') }}">🏡 Dashboard</a>
            <a href="{{ route('admin.mahasiswa.index') }}">🎓 Kelola Data Mahasiswa</a>
            <a href="{{ route('admin.dosen.index') }}" class="active">👨‍🏫 Kelola Data Dosen</a>
            <a href="{{ route('admin.akun.index') }}">👤 Kelola Akun Pengguna</a>
            <a href="{{ route('admin.kelompok.index') }}">👥 Kelompok Mabim</a>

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
                <h1>Edit Data Dosen</h1>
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
                    <h2>Formulir Dosen PA</h2>
                    <p>Perbarui informasi dosen yang sudah terdaftar.</p>
                </div>
            </div>

            <form action="{{ route('admin.dosen.update', $dosen->id) }}"
                  method="POST" class="form-mahasiswa">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Dosen</label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $dosen->name) }}" required>
                    @error('name')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $dosen->email) }}" required>
                    @error('email')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password"
                        placeholder="Kosongkan jika tidak ingin mengubah password">
                    @error('password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.dosen.index') }}" class="btn-batal">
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
