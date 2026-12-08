<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Dashboard Mahasiswa | SIMAP</title>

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

                <a href="{{ route('mahasiswa.dashboard') }}" class="menu-link active">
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

                <a href="{{ route('mahasiswa.portofolio.index') }}" class="menu-link">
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
                    <h2>Dashboard</h2>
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

            <section class="welcome-card">

                <div class="welcome-content">

                    <p>Selamat datang di SIMAP!</p>

                    <h3>Halo, {{ Auth::user()->name }}!</h3>

                    <span>
                        Temukan dan pantau rekam jejak kegiatanmu
                        selama menjadi mahasiswa.
                    </span>

                </div>

                <div class="welcome-decoration"></div>

            </section>

            <section class="summary-grid">

                <div class="summary-card">

                    <p>Total Aktivitas</p>

                    <h3>0</h3>

                    <span>Aktivitas tercatat</span>

                </div>


                <div class="summary-card">

                    <p>Portofolio</p>

                    <h3>0</h3>

                    <span>Dokumentasi kegiatan</span>

                </div>


                <div class="summary-card">

                    <p>Status Akademik</p>

                    <h3>Mahasiswa</h3>

                    <span>Akun aktif</span>

                </div>

            </section>

            <section class="activity-section" id="aktivitas">

                <div class="section-heading">

                    <h3>Aktivitas Terbaru</h3>

                    <p>
                        Ringkasan aktivitas yang telah tercatat
                        dalam sistem SIMAP.
                    </p>

                </div>


                <div class="empty-activity">

                    <div class="empty-icon">📋</div>

                    <h4>Belum ada aktivitas</h4>

                    <p>
                        Aktivitas yang kamu tambahkan nantinya
                        akan ditampilkan di bagian ini.
                    </p>

                </div>

            </section>

        </main>

    </div>

</body>
</html>

