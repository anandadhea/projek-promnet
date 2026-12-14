<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestasi Saya - SIMAP</title>

    @vite(['resources/css/mahasiswa.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">

        <div class="sidebar-brand">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo Kemakom">
            <div>
                <h2>SIMAP</h2>
                <p>Sistem Informasi Mahasiswa</p>
            </div>
        </div>

        <nav class="sidebar-menu">

            <p class="menu-heading">MENU UTAMA</p>

            <a href="{{ route('mahasiswa.dashboard') }}" class="menu-link">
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

            <a href="{{ route('mahasiswa.prestasi.index') }}" class="menu-link active">
                <span>🏆</span>
                Prestasi Saya
            </a>

            <a href="{{ route('mahasiswa.portofolio.index') }}" class="menu-link {{ request()->routeIs('mahasiswa.portofolio.*') ? 'active' : '' }}">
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
                <h2>Prestasi Saya</h2>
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

        <section class="page-content">

            <div class="activity-heading">

                <div>
                    <span class="section-eyebrow">
                        PENCAPAIAN DAN PENGHARGAAN
                    </span>

                    <h1>Prestasi Saya</h1>

                    <p>
                        Dokumentasikan berbagai pencapaian dan penghargaan
                        yang telah kamu raih selama menjadi mahasiswa.
                    </p>
                </div>

                <a href="{{ route('mahasiswa.prestasi.create') }}"
                   class="btn-add-activity">
                    + Tambah Prestasi
                </a>

            </div>

            <div class="activity-summary">

                <div class="activity-summary-card">
                    <span class="summary-icon">🏆</span>
                    <div>
                        <p>Total Prestasi</p>
                        <h3>{{ $prestasi->count() }}</h3>
                    </div>
                </div>

                <div class="activity-summary-card">
                    <span class="summary-icon">⏳</span>
                    <div>
                        <p>Menunggu Verifikasi</p>
                        <h3>{{ $prestasi->where('status', 'menunggu')->count() }}</h3>
                    </div>
                </div>

                <div class="activity-summary-card">
                    <span class="summary-icon">✓</span>
                    <div>
                        <p>Terverifikasi</p>
                        <h3>{{ $prestasi->where('status', 'terverifikasi')->count() }}</h3>
                    </div>
                </div>

            </div>

            <div class="activity-list-section">

                <div class="activity-list-heading">
                    <h2>Daftar Prestasi</h2>

                    <p>
                        Seluruh pencapaian yang sudah kamu dokumentasikan.
                    </p>
                </div>

                @if($prestasi->count() > 0)

                    <div class="activity-table-wrapper">

                        <table class="activity-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Prestasi</th>
                                    <th>Jenis</th>
                                    <th>Tingkat</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($prestasi as $item)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <strong>{{ $item->nama_prestasi }}</strong>
                                            <small>
                                                {{ $item->penyelenggara ?? 'Penyelenggara tidak dicantumkan' }}
                                            </small>
                                        </td>

                                        <td>{{ $item->jenis }}</td>

                                        <td>{{ $item->tingkat }}</td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            <span class="activity-status status-{{ $item->status }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="activity-actions">

                                                <a href="{{ route('mahasiswa.prestasi.show', $item->id) }}">
                                                    Detail
                                                </a>

                                                <a href="{{ route('mahasiswa.prestasi.edit', $item->id) }}">
                                                    Edit
                                                </a>

                                                <form action="{{ route('mahasiswa.prestasi.destroy', $item->id) }}"
                                                      method="POST"
                                                      class="delete-form"
                                                      data-activity-name="{{ $item->nama_prestasi }}">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit">Hapus</button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="activity-empty">

                        <div class="empty-icon">🏆</div>

                        <h3>Belum Ada Prestasi</h3>

                        <p>
                            Kamu belum menambahkan data prestasi.
                            Yuk, dokumentasikan pencapaian dan penghargaanmu!
                        </p>

                        <a href="{{ route('mahasiswa.prestasi.create') }}"
                           class="btn-add-activity">
                            + Tambah Prestasi Pertama
                        </a>

                    </div>

                @endif

            </div>

        </section>

    </main>


</div>

<div class="delete-modal-overlay" id="deleteModal">
    <div class="delete-modal">

        <div class="delete-modal-icon">!</div>

        <h3>Hapus Prestasi?</h3>

        <p>
            Apakah kamu yakin ingin menghapus prestasi
            <strong id="deleteActivityName"></strong>?
            Data yang sudah dihapus tidak dapat dikembalikan.
        </p>

        <div class="delete-modal-actions">
            <button type="button" class="btn-delete-cancel" id="cancelDelete">
                Batal
            </button>

            <button type="button" class="btn-delete-confirm" id="confirmDelete">
                Ya, Hapus
            </button>
        </div>

    </div>
</div>

@if(session('success'))
    <div class="success-overlay" id="successOverlay">
        <div class="success-modal">
            <div class="success-icon">✓</div>
            <h3>Berhasil!</h3>
            <p>{{ session('success') }}</p>
        </div>
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    const overlay = document.getElementById('successOverlay');

    if (overlay) {
        setTimeout(function () {
            overlay.style.transition = 'opacity 0.3s ease';
            overlay.style.opacity = '0';

            setTimeout(function () {
                overlay.remove();
            }, 300);

        }, 2500);
    }

    const deleteModal = document.getElementById('deleteModal');
    const deleteActivityName = document.getElementById('deleteActivityName');
    const cancelDelete = document.getElementById('cancelDelete');
    const confirmDelete = document.getElementById('confirmDelete');

    let selectedForm = null;

    document.querySelectorAll('.delete-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            selectedForm = form;

            deleteActivityName.textContent = form.dataset.activityName;

            deleteModal.classList.add('active');
        });

    });

    cancelDelete.addEventListener('click', function () {
        deleteModal.classList.remove('active');
        selectedForm = null;
    });

    confirmDelete.addEventListener('click', function () {
        if (selectedForm) {
            selectedForm.submit();
        }
    });

    deleteModal.addEventListener('click', function (event) {
        if (event.target === deleteModal) {
            deleteModal.classList.remove('active');
            selectedForm = null;
        }
    });

});
</script>
</body>
</html>
