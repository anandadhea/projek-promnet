
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa | SIMAP</title>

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

                <a href="{{ route('mahasiswa.profil') }}" class="menu-link active">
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
                    <h2>Profil Saya</h2>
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

            <section class="profile-page">

                <div class="profile-hero">

                    <div class="profile-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="profile-hero-content">
                        <h3>{{ Auth::user()->name }}</h3>
                        <p>{{ Auth::user()->email }}</p>

                        <span class="profile-status">
                            ● Akun Aktif
                        </span>
                    </div>

                </div>

                <div class="profile-info">

                    <h3>Informasi Pribadi</h3>

                    <div class="profile-info-grid">

                        <div class="profile-info-item">
                            <p>Nama Lengkap</p>
                            <h4>{{ Auth::user()->name }}</h4>
                        </div>

                        <div class="profile-info-item">
                            <p>Alamat Email</p>
                            <h4>{{ Auth::user()->email }}</h4>
                        </div>

                        <div class="profile-info-item">
                            <p>Status Akun</p>
                            <h4>Aktif</h4>
                        </div>

                        <div class="profile-info-item">
                            <p>Bergabung Sejak</p>
                            <h4>{{ Auth::user()->created_at->format('d F Y') }}</h4>
                        </div>

                    </div>

                </div>

                <div class="profile-note">
                    <span>💡</span>

                    <p>
                        Setiap perjalanan punya cerita. Yuk, mulai dokumentasikan aktivitas dan pencapaianmu selama menjadi mahasiswa!
                    </p>
                </div>

            </section>

        </main>
    </div>
</body>
</html>
