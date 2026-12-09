<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa | SIMAP</title>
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
            <a href="{{ route('admin.mahasiswa.index') }}" class="active">🎓 Kelola Data Mahasiswa</a>
            <a href="{{ route('admin.dosen.index') }}">👨‍🏫 Kelola Data Dosen</a>
            <a href="{{ route('admin.akun.index') }}">👤 Kelola Akun Pengguna</a>
            <a href="{{ route('admin.kelompok.index') }}">👥 Kelompok Mabim</a>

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
                <h2>Tambah Data Mahasiswa</h2>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">🛠️</div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </header>

        <section class="welcome-section">
            <div>
                <span class="welcome-label">PENGELOLAAN DATA</span>
                <h1>Tambah Mahasiswa</h1>
                <p>Masukkan informasi mahasiswa untuk membuat akun SIMAP.</p>
            </div>
        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">FORMULIR MAHASISWA</span>
                    <h2>Informasi Akun Mahasiswa</h2>
                </div>
            </div>

            @if($errors->any())
                <div class="success-alert" style="background: #FCE8E8; color: #A83232;">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-mahasiswa">
                <form action="{{ route('admin.mahasiswa.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nama Mahasiswa</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input
                            type="password"
                            name="password"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Kelompok Mabim</label>
                        <select name="kelompok_mabim_id">
                            <option value="">Belum ditentukan</option>

                            @foreach($kelompok as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ old('kelompok_mabim_id') == $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->nama_kelompok }}
                                    - Dosen PA: {{ $item->dosenPa->name ?? 'Belum ditentukan' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-simpan">
                            Simpan Mahasiswa
                        </button>

                        <a
                            href="{{ route('admin.mahasiswa.index') }}"
                            class="btn-batal"
                        >
                            Batal
                        </a>
                    </div>

                </form>
            </div>

        </section>

    </main>
</div>

</body>
</html>
