<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen PA | SIMAP</title>
    @vite(['resources/css/dosen-pa.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo KMK UPI">
            <h2>SIMAP</h2>
            <p>Sistem Informasi Aktivitas Mahasiswa</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('dosen-pa.dashboard') }}" class="active">🏡 Dashboard</a>
            <a href="{{ route('dosen-pa.mahasiswa.index') }}">👥 Mahasiswa Bimbingan</a>
            <a href="{{ route('dosen-pa.monitoring.index') }}">📚 Monitoring Aktivitas</a>
            <a href="{{ route('dosen-pa.prestasi.index') }}">🏆 Monitoring Prestasi</a>
            <a href="{{ route('dosen-pa.verifikasi.index') }}">📝 Verifikasi Aktivitas</a>
            <a href="{{ route('dosen-pa.catatan.index') }}">📋 Catatan Bimbingan</a>
            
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
                <h2>Dashboard Dosen PA</h2>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">👨‍🏫</div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Dosen Pembimbing Akademik</span>
                </div>
            </div>
        </header>

        <section class="welcome-section">
            <div>
                <span class="welcome-label">HALO, DOSEN PA!</span>
                <h1>Selamat Datang, {{ Auth::user()->name }} 👋</h1>
                <p>Pantau perkembangan dan aktivitas mahasiswa bimbingan anda melalui SIMAP.</p>
            </div>

            <div class="welcome-decoration">🎓</div>
        </section>

        <!-- RINGKASAN -->
        <section class="summary-section">

            <div class="summary-card">
                <div class="summary-icon">👥</div>
                <div>
                    <p>Total Mahasiswa Bimbingan</p>
                    <h2>{{ $mahasiswa->count() }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">📚</div>
                <div>
                    <p>Total Aktivitas Mahasiswa</p>
                    <h2>{{ $totalAktivitas }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">⏳</div>
                <div>
                    <p>Menunggu Verifikasi</p>
                    <h2>{{ $aktivitasMenunggu }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">✅</div>
                <div>
                    <p>Aktivitas Terverifikasi</p>
                    <h2>{{ $aktivitasTerverifikasi }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">🏆</div>
                <div>
                    <p>Total Prestasi Mahasiswa</p>
                    <h2>{{ $totalPrestasi }}</h2>
                </div>
            </div>

        </section>

        <section class="content-section" id="mahasiswa">

            <div class="section-heading">
                <div>
                    <span class="section-label">DATA BIMBINGAN</span>
                    <h2>Mahasiswa Bimbingan</h2>
                    <p>Daftar mahasiswa yang berada dalam bimbingan akademikmu.</p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Email</th>
                            <th>Status Akun</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mahasiswa as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>
                                    <span class="status-badge">Mahasiswa</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-data">
                                    Belum ada mahasiswa yang ditetapkan sebagai
                                    mahasiswa bimbingan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <section class="content-section" id="aktivitas">

            <div class="section-heading">
                <div>
                    <span class="section-label">MONITORING</span>
                    <h2>Aktivitas Mahasiswa</h2>
                    <p>Ringkasan aktivitas yang telah dicatat mahasiswa bimbingan.</p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Aktivitas</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $daftarAktivitas = \App\Models\Aktivitas::whereIn(
                                'user_id',
                                $mahasiswa->pluck('id')
                            )->with('mahasiswa')->latest()->get();
                        @endphp

                        @forelse($daftarAktivitas as $index => $aktivitas)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $aktivitas->mahasiswa->name }}</td>
                                <td>{{ $aktivitas->nama_aktivitas }}</td>
                                <td>{{ $aktivitas->kategori }}</td>
                                <td>{{ \Carbon\Carbon::parse($aktivitas->tanggal_mulai)->format('d/m/Y') }}</td>
                                <td>{{ ucfirst($aktivitas->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-data">
                                    Belum ada aktivitas dari mahasiswa bimbingan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <section class="content-section" id="verifikasi">

            <div class="section-heading">
                <div>
                    <span class="section-label">VERIFIKASI</span>
                    <h2>Aktivitas Menunggu Verifikasi</h2>
                    <p>Aktivitas mahasiswa yang masih menunggu pemeriksaan.</p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Mahasiswa</th>
                            <th>Nama Aktivitas</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($daftarAktivitas->where('status', 'menunggu') as $aktivitas)
                            <tr>
                                <td>{{ $aktivitas->mahasiswa->name }}</td>
                                <td>{{ $aktivitas->nama_aktivitas }}</td>
                                <td>{{ \Carbon\Carbon::parse($aktivitas->tanggal_mulai)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="status-badge">Menunggu</span>
                                </td>
                                <td>
                                    <div class="activity-actions">
                                        <a href="{{ route('dosen-pa.monitoring.detail', $aktivitas->id) }}">Lihat Detail</a>
                                        <form action="{{ route('dosen-pa.aktivitas.verifikasi', $aktivitas->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn-verifikasi">
                                                ✓ Verifikasi
                                            </button>
                                        </form>
                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-data">
                                    Tidak ada aktivitas yang menunggu verifikasi.
                                </td>
                            </tr>
                        @endforelse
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
