<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Keterlibatan Mahasiswa | SIMAP</title>
    @vite(['resources/css/prodi.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">

        <div class="sidebar-logo">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo KMK">
            <div>
                <h2>SIMAP</h2>
                <p>Sistem Informasi Aktivitas Mahasiswa</p>
            </div>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('prodi.dashboard') }}">🏡 Dashboard</a>

            <a href="{{ route('prodi.rekap-aktivitas') }}">
                📋 Rekap Aktivitas Mahasiswa
            </a>

            <a href="{{ route('prodi.monitoring-keterlibatan') }}" class="active">
                📊 Monitoring Keterlibatan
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

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="topbar-subtitle">
                    Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
                </p>
                <h2>Monitoring Keterlibatan Mahasiswa</h2>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">🎓</div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Program Studi</span>
                </div>
            </div>
        </header>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <h2>Keterlibatan Mahasiswa</h2>
                    <p>
                        Gambaran partisipasi mahasiswa berdasarkan aktivitas
                        yang tercatat dalam SIMAP.
                    </p>
                </div>
            </div>

            <!-- RINGKASAN -->
            <div class="summary-section">

                <div class="summary-card">
                    <h3>Total Mahasiswa</h3>
                    <p>{{ $totalMahasiswa }}</p>
                </div>

                <div class="summary-card">
                    <h3>Mahasiswa Terlibat</h3>
                    <p>{{ $mahasiswaTerlibat }}</p>
                </div>

                <div class="summary-card">
                    <h3>Belum Terlibat</h3>
                    <p>{{ $totalMahasiswa - $mahasiswaTerlibat }}</p>
                </div>

            </div>

            <!-- REKAP KATEGORI -->
            <div class="content-card">

                <div class="section-heading">
                    <div>
                        <h2>Rekap Berdasarkan Kategori</h2>
                        <p>
                            Jumlah aktivitas mahasiswa pada setiap kategori.
                        </p>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kategori Aktivitas</th>
                                <th>Jumlah Aktivitas</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($rekapKategori as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ $item->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align: center;">
                                        Belum ada data aktivitas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="dashboard-footer">
            <p>
                © {{ date('Y') }} SIMAP - Sistem Informasi Aktivitas Mahasiswa
            </p>
        </footer>

    </main>

</div>

</body>
</html>
