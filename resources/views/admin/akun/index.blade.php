<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Pengguna</title>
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
            <a href="{{ route('admin.dosen.index') }}">👨‍🏫 Kelola Data Dosen</a>
            <a href="{{ route('admin.akun.index') }}" class="active">👤 Kelola Akun Pengguna</a>
            <a href="{{ route('admin.kelompok.index') }}">👥 Kelompok Mabim</a>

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

        @if(session('error'))
            <div class="error-alert">
                <span>!</span>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <header class="topbar">
            <div>
                <p class="topbar-subtitle">
                    Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
                </p>
                <h1>Kelola Akun Pengguna</h1>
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
                    <h2>Daftar Akun Pengguna</h2>
                    <p>Informasi seluruh akun yang terdaftar dalam sistem SIMAP.</p>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Status Akun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengguna as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>

                                <td>
                                    @if($item->role == 'mahasiswa')
                                        Mahasiswa
                                    @elseif($item->role == 'dosen-pa')
                                        Dosen PA
                                    @else
                                        Admin
                                    @endif
                                </td>

                                <td>
                                    @if($item->status == 'aktif')
                                        <span class="status-badge status-aktif">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="status-badge status-nonaktif">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->id != auth()->id())
                                        <form action="{{ route('admin.akun.status', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin mengubah status akun ini?')">
                                            @csrf
                                            @method('PUT')

                                            @if($item->status == 'aktif')
                                                <input type="hidden" name="status" value="nonaktif">
                                                <button type="submit" class="btn-hapus">
                                                    Nonaktifkan
                                                </button>
                                            @else
                                                <input type="hidden" name="status" value="aktif">
                                                <button type="submit" class="btn-simpan">
                                                    Aktifkan
                                                </button>
                                            @endif
                                        </form>
                                    @else
                                        <span>Akun Anda</span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    Belum ada akun pengguna.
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
