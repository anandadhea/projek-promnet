<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Bimbingan | SIMAP</title>
    @vite(['resources/css/dosen-pa.css', 'resources/js/app.js'])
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
            <a href="{{ route('dosen-pa.dashboard') }}">🏡 Dashboard</a>
            <a href="{{ route('dosen-pa.mahasiswa.index') }}">👥 Mahasiswa Bimbingan</a>
            <a href="{{ route('dosen-pa.monitoring.index') }}">📚 Monitoring Aktivitas</a>
            <a href="{{ route('dosen-pa.prestasi.index') }}">🏆 Monitoring Prestasi</a>
            <a href="{{ route('dosen-pa.monitoring.index') }}">📝 Verifikasi Aktivitas</a>
            <a href="{{ route('dosen-pa.catatan.index') }}" class="active">📋 Catatan Bimbingan</a>
            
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
                <h2>Catatan Bimbingan</h2>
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
                <span class="welcome-label">CATATAN AKADEMIK</span>
                <h1>Catatan Bimbingan Mahasiswa 📋</h1>
                <p>
                    Kelola catatan, evaluasi, dan arahan untuk mahasiswa
                    yang berada dalam bimbingan akademikmu.
                </p>
            </div>

            <div class="welcome-decoration">🎓</div>
        </section>

        <section class="summary-section">

            <div class="summary-card">
                <div class="summary-icon">👥</div>
                <div>
                    <p>Mahasiswa Bimbingan</p>
                    <h2>{{ $mahasiswa->count() }}</h2>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">📋</div>
                <div>
                    <p>Total Catatan</p>
                    <h2>{{ $catatan->count() }}</h2>
                </div>
            </div>

        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">DOKUMENTASI BIMBINGAN</span>
                    <h2>Daftar Catatan</h2>
                    <p>Catatan dan arahan yang telah diberikan kepada mahasiswa.</p>
                </div>

                <a href="{{ route('dosen-pa.catatan.create') }}"
                   class="btn-verifikasi"
                   style="text-decoration: none; display: inline-block;">
                    + Tambah Catatan
                </a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Isi Catatan</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($catatan as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->mahasiswa->name }}</td>
                                <td>{{ $item->catatan }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>

                                <td>

                                    <div class="catatan-action">
                                        <a href="{{ route('dosen-pa.catatan.edit', $item->id) }}" class="btn-edit-catatan">
                                            ✏️ Edit
                                        </a>

                                        <form action="{{ route('dosen-pa.catatan.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="btn-hapus-catatan" onclick="bukaPopupHapus(this)">
                                                🗑 Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-data">
                                    Belum ada catatan bimbingan yang dibuat.
                                    Silakan tambahkan catatan baru.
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


<div class="popup-hapus-overlay" id="popupHapus">
    <div class="popup-hapus">
        <div class="popup-hapus-icon">!</div>

        <h3>Yakin ingin menghapus catatan?</h3>

        <p>
            Catatan bimbingan yang dihapus tidak dapat dikembalikan.
            Apakah kamu yakin ingin melanjutkan?
        </p>

        <div class="popup-hapus-actions">
            <button type="button"
                    class="btn-popup-batal"
                    onclick="tutupPopupHapus()">
                Batal
            </button>

            <button type="button"
                    class="btn-popup-konfirmasi"
                    onclick="konfirmasiHapus()">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
    let formHapusAktif = null;

    function bukaPopupHapus(button) {
        formHapusAktif = button.closest('form');
        document.getElementById('popupHapus').classList.add('active');
    }

    function tutupPopupHapus() {
        document.getElementById('popupHapus').classList.remove('active');
        formHapusAktif = null;
    }

    function konfirmasiHapus() {
        if (formHapusAktif) {
            formHapusAktif.submit();
        }
    }
</script>

</body>
</html>
