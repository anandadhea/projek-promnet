<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Mahasiswa | SIMAP</title>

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
                <h2>Kelola Data Mahasiswa</h2>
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
                <h1>Data Mahasiswa</h1>
                <p>
                    Kelola informasi mahasiswa yang terdaftar
                    dalam sistem SIMAP.
                </p>
            </div>

            <div class="welcome-decoration">🎓</div>
        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">DATA PENGGUNA</span>
                    <h2>Daftar Mahasiswa</h2>
                    <p>Seluruh mahasiswa yang terdaftar dalam SIMAP.</p>
                </div>

                <a href="{{ route('admin.mahasiswa.create') }}" class="btn-tambah">
                    + Tambah Mahasiswa
                </a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Email</th>
                            <th>Dosen PA</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mahasiswa as $index => $mhs)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $mhs->name }}</td>
                                <td>{{ $mhs->email }}</td>
                                <td>
                                    {{ $mhs->dosenPa->name ?? 'Belum ditentukan' }}
                                </td>
                                <td>
                                    <div class="aksi-buttons">

                                        <a href="{{ route('admin.mahasiswa.edit', $mhs->id) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.mahasiswa.destroy', $mhs->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-hapus">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-data">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="dashboard-footer">
            <p>
                © {{ date('Y') }} SIMAP — Sistem Informasi Pendataan
                dan Monitoring Aktivitas Mahasiswa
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
