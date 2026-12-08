
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aktivitas Mahasiswa | SIMAP</title>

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

                <a href="{{ route('mahasiswa.profil') }}" class="menu-link">
                    <span>👤</span>
                    Profil Saya
                </a>

                <a href="{{ route('mahasiswa.aktivitas.index') }}" class="menu-link active">
                    <span>📚</span>
                    Aktivitas Mahasiswa
                </a>

                <a href="{{ route('mahasiswa.portofolio.index') }}" class="menu-link {{ request()->routeIs('mahasiswa.portofolio.*') ? 'active' : '' }}">
                    <span>🎓</span>
                    Portofolio
                </a>

                <a href="{{ route('mahasiswa.prestasi.index') }}" class="menu-link {{ request()->routeIs('mahasiswa.prestasi.*') ? 'active' : '' }}">
                    <span>🏆</span>
                    Prestasi Saya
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
                    <h2>Aktivitas Mahasiswa</h2>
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
                            DOKUMENTASI PERJALANAN
                        </span>

                        <h1>Aktivitas Saya</h1>

                        <p>
                            Catat dan dokumentasikan berbagai kegiatan serta
                            pengalamanmu selama menjadi mahasiswa.
                        </p>
                    </div>

                    <a href="{{ route('mahasiswa.aktivitas.create') }}"
                       class="btn-add-activity">
                        + Tambah Aktivitas
                    </a>

                </div>

               
                @if(session('success'))
                    <div class="success-overlay" id="successOverlay">

                        <div class="success-popup">

                            <div class="success-popup-icon">✓</div>

                                <h3>Berhasil!</h3>

                                    <p>{{ session('success') }}</p>

                         </div>

                    </div>
            @endif

                <div class="activity-summary">

                    <div class="activity-summary-card">
                        <span class="summary-icon">📚</span>

                        <div>
                            <p>Total Aktivitas</p>
                            <h3>{{ $aktivitas->count() }}</h3>
                        </div>
                    </div>

                    <div class="activity-summary-card">
                        <span class="summary-icon">⏳</span>

                        <div>
                            <p>Menunggu Verifikasi</p>
                            <h3>{{ $aktivitas->where('status', 'menunggu')->count() }}</h3>
                        </div>
                    </div>

                    <div class="activity-summary-card">
                        <span class="summary-icon">✓</span>

                        <div>
                            <p>Terverifikasi</p>
                            <h3>{{ $aktivitas->where('status', 'terverifikasi')->count() }}</h3>
                        </div>
                    </div>

                </div>

                <div class="activity-list-section">

                    <div class="activity-list-heading">
                        <h2>Daftar Aktivitas</h2>

                        <p>
                            Seluruh kegiatan yang sudah kamu dokumentasikan.
                        </p>
                    </div>

                    @if($aktivitas->count() > 0)

                        <div class="activity-table-wrapper">

                            <table class="activity-table">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Aktivitas</th>
                                        <th>Kategori</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($aktivitas as $item)

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                <strong>{{ $item->nama_aktivitas }}</strong>

                                                <small>
                                                    {{ $item->penyelenggara ?? 'Penyelenggara tidak dicantumkan' }}
                                                </small>
                                            </td>

                                            <td>{{ $item->kategori }}</td>

                                            <td>
                                                {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                                            </td>

                                            <td>
                                                <span class="activity-status status-{{ $item->status }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>

                                            <td>
                                                <div class="activity-actions">

                                                    <a href="{{ route('mahasiswa.aktivitas.show', $item->id) }}">
                                                        Detail
                                                    </a>

                                                    <a href="{{ route('mahasiswa.aktivitas.edit', $item->id) }}">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('mahasiswa.aktivitas.destroy', $item->id) }}" method="POST" class="delete-form" data-activity-name="{{ $item->nama_aktivitas }}">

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

                            <div class="empty-icon">📂</div>

                            <h3>Belum Ada Aktivitas</h3>

                            <p>
                                Kamu belum menambahkan aktivitas apa pun. Mulai dokumentasikan pengalaman dan pencapaianmu!
                            </p>

                            <a href="{{ route('mahasiswa.aktivitas.create') }}"
                               class="btn-add-activity">
                                + Tambah Aktivitas Pertama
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

            <h3>Hapus Aktivitas?</h3>

                <p>
                 Apakah kamu yakin ingin menghapus aktivitas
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


