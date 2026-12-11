<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelompok Mabim | SIMAP</title>
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo Kemakom">

            <div>
                <h2>SIMAP</h2>
                <p>Sistem Informasi Aktivitas Mahasiswa</p>
            </div>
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

        @if(session('success'))
            <div class="success-alert">
                <span>✓</span>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <header class="topbar">
            <div>
                <p class="topbar-subtitle">
                    Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
                </p>
                <h1>Kelompok Mabim</h1>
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
                    <h2>Daftar Kelompok Mabim</h2>
                    <p>Kelola kelompok dan penugasan dosen pembimbing akademik.</p>
                </div>

                <a href="{{ route('admin.kelompok.create') }}" class="btn-simpan">
                    + Tambah Kelompok
                </a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kelompok</th>
                            <th>Dosen PA</th>
                            <th>Jumlah Mahasiswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kelompok as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_kelompok }}</td>
                                <td>{{ $item->dosenPa->name ?? 'Belum ditentukan' }}</td>
                                <td>{{ $item->mahasiswa_count }} Mahasiswa</td>

                                <td>
                                    <div class="aksi-buttons">

                                        <a href="{{ route('admin.kelompok.edit', $item->id) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.kelompok.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kelompok ini? Mahasiswa di dalamnya tidak akan ikut terhapus.')">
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
                                <td colspan="5" class="empty-state">
                                    Belum ada kelompok Mabim.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

    </main>
</div>

</body>
</html>
