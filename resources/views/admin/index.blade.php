<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SIMAP</title>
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

            <a href="{{ route('admin.dashboard') }}" class="active">
                🏡 Dashboard
            </a>

            <a href="{{ route('admin.mahasiswa.index') }}">
                🎓 Kelola Data Mahasiswa
            </a>

            <a href="{{ route('admin.dosen.index') }}">
                👨‍🏫 Kelola Data Dosen
            </a>

            <a href="{{ route('admin.akun.index') }}">
                👤 Kelola Akun Pengguna
            </a>

            <a href="{{ route('admin.kelompok.index') }}">
                👥 Kelompok Mabim
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link logout-button">
                    ↪️ Keluar
                </button>
            </form>

        </nav>

        <div class="sidebar-footer">
            <p>SIMAP • KEMAKOM UPI</p>
        </div>

    </aside>

    <main class="main-content">

        @if(session('success'))
            <div class="success-alert" id="successAlert">
                <span>✓</span>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <header class="topbar">

            <div>
                <p class="topbar-subtitle">
                    Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
                </p>
                <h2>Dashboard Admin</h2>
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
                <span class="welcome-label">HALO, ADMIN!</span>

                <h1>Selamat Datang, {{ Auth::user()->name }} 👋</h1>

                <p>
                    Kelola data pengguna dan kelompok bimbingan akademik
                    melalui sistem SIMAP.
                </p>
            </div>

            <div class="welcome-decoration">🎓</div>

        </section>

        <section class="summary-section">

            <div class="summary-card">
                <div class="summary-icon">👥</div>
                <div>
                    <p>Total Mahasiswa</p>
                    <h2>{{ $totalMahasiswa }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">👨‍🏫</div>
                <div>
                    <p>Total Dosen PA</p>
                    <h2>{{ $totalDosen }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">👤</div>
                <div>
                    <p>Total Akun Pengguna</p>
                    <h2>{{ $totalPengguna }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">📋</div>
                <div>
                    <p>Mahasiswa Memiliki Dosen PA</p>
                    <h2>{{ $mahasiswaTerdaftar }}</h2>
                </div>
            </div>

        </section>

        <!-- INFORMASI ADMIN -->
        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">PENGELOLAAN SISTEM</span>
                    <h2>Pengelolaan Data SIMAP</h2>
                    <p>
                        Kelola informasi mahasiswa, dosen, akun pengguna,
                        dan kelompok bimbingan akademik.
                    </p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Data</th>
                            <th>Total</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Mahasiswa</td>
                            <td>{{ $totalMahasiswa }}</td>
                            <td>Data mahasiswa terdaftar</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Dosen PA</td>
                            <td>{{ $totalDosen }}</td>
                            <td>Data dosen pembimbing akademik</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Akun Pengguna</td>
                            <td>{{ $totalPengguna }}</td>
                            <td>Seluruh akun dalam sistem</td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>Mahasiswa dengan Dosen PA</td>
                            <td>{{ $mahasiswaTerdaftar }}</td>
                            <td>Mahasiswa yang sudah memiliki pembimbing</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="dashboard-footer">
            <p>
                © {{ date('Y') }} SIMAP — Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
            </p>
        </footer>

    </main>

</div>

<script>
    setTimeout(function() {
        const alert = document.getElementById('successAlert');

        if (alert) {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';

            setTimeout(function() {
                alert.remove();
            }, 300);
        }
    }, 3000);
</script>

</body>
</html>
