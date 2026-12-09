<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Catatan Bimbingan | SIMAP</title>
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

        <header class="topbar">
            <div>
                <p class="topbar-subtitle">
                    Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
                </p>
                <h2>Tambah Catatan Bimbingan</h2>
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
                <span class="welcome-label">DOKUMENTASI BIMBINGAN</span>
                <h1>Tambah Catatan Baru 📋</h1>
                <p>
                    Berikan catatan, evaluasi, atau arahan kepada mahasiswa
                    yang berada dalam bimbingan akademikmu.
                </p>
            </div>

            <div class="welcome-decoration">🎓</div>
        </section>

        <section class="content-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">FORMULIR BIMBINGAN</span>
                    <h2>Informasi Catatan</h2>
                    <p>Lengkapi informasi berikut untuk membuat catatan bimbingan.</p>
                </div>
            </div>

            <form action="{{ route('dosen-pa.catatan.store') }}"
                  method="POST"
                  class="catatan-form">

                @csrf

                <div class="form-group">
                    <label for="mahasiswa_id">Mahasiswa Bimbingan</label>

                    <select name="mahasiswa_id" id="mahasiswa_id" required>
                        <option value="">Pilih Mahasiswa</option>

                        @foreach($mahasiswa as $item)
                            <option value="{{ $item->id }}"
                                {{ old('mahasiswa_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('mahasiswa_id')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="catatan">Isi Catatan Bimbingan</label>

                    <textarea
                        name="catatan"
                        id="catatan"
                        rows="7"
                        placeholder="Tuliskan catatan, evaluasi, atau arahan untuk mahasiswa..."
                        required>{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('dosen-pa.catatan.index') }}"
                       class="btn-kembali">
                        Kembali
                    </a>

                    <button type="submit" class="btn-simpan-catatan">
                        ✓ Simpan Catatan
                    </button>
                </div>

            </form>

        </section>

        <footer class="dashboard-footer">
            <p>
                © {{ date('Y') }} SIMAP — Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa
            </p>
        </footer>

    </main>
</div>

</body>
</html>
