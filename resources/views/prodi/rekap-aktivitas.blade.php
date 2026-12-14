
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Aktivitas Mahasiswa | SIMAP</title>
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
            <a href="{{ route('prodi.rekap-aktivitas') }}" class="active">📋 Rekap Aktivitas Mahasiswa</a>
            <a href="{{ route('prodi.monitoring-keterlibatan') }}" >📊 Monitoring Keterlibatan</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link logout-button"> ↪️ Keluar </button>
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
                <h2>Rekap Aktivitas Mahasiswa</h2>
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
                    <h2>Data Aktivitas Mahasiswa</h2>
                    <p>Rekap seluruh aktivitas mahasiswa yang tercatat dalam SIMAP.</p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Dosen PA</th>
                            <th>Nama Aktivitas</th>
                            <th>Kategori</th>
                            <th>Tingkat</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($aktivitas as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->mahasiswa->name ?? '-' }}</td>
                                <td>{{ $item->mahasiswa->dosenPa->name ?? '-' }}</td>
                                <td>{{ $item->nama_aktivitas }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->tingkat }}</td>
                                <td>{{ $item->tanggal_mulai }}</td>
                                <td>{{ ucfirst($item->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center;">
                                    Belum ada data aktivitas mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="dashboard-footer">
            <p>© {{ date('Y') }} SIMAP - Sistem Informasi Aktivitas Mahasiswa</p>
        </footer>

    </main>
</div>

</body>
</html>
