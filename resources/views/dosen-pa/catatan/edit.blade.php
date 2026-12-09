<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan Bimbingan | SIMAP</title>
    @vite(['resources/css/dosen-pa.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo KMK UPI">
            <h2>SIMAP</h2>
            <p>Sistem Informasi Mahasiswa</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('dosen-pa.dashboard') }}">🏡 Dashboard</a>
            <a href="{{ route('dosen-pa.mahasiswa.index') }}">👥 Mahasiswa Bimbingan</a>
            <a href="{{ route('dosen-pa.monitoring.index') }}">📊 Monitoring Aktivitas</a>
            <a href="{{ route('dosen-pa.prestasi.index') }}">🏆 Monitoring Prestasi</a>
            <a href="{{ route('dosen-pa.monitoring.index') }}">✓ Verifikasi Aktivitas</a>
            <a href="{{ route('dosen-pa.catatan.index') }}" class="active">📝 Catatan Bimbingan</a>

            <form action="{{ route('logout') }}" method="POST">
                 @csrf
                <button type="submit" class="menu-link logout-button">
                    ↪️ Keluar
                </button>
            </form>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link logout-button">
                    ↪️ Keluar
                </button>
            </form>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Edit Catatan Bimbingan</h2>
                <p>Perbarui catatan perkembangan mahasiswa bimbingan.</p>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">👨‍🏫</div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Dosen Pembimbing Akademik</span>
                </div>
            </div>
        </header>

        <form action="{{ route('dosen-pa.catatan.update', $catatan->id) }}"
              method="POST"
              class="catatan-form">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="mahasiswa_id">Pilih Mahasiswa</label>

                <select name="mahasiswa_id" id="mahasiswa_id" required>
                    <option value="">-- Pilih Mahasiswa --</option>

                    @foreach($mahasiswa as $mhs)
                        <option value="{{ $mhs->id }}"
                            {{ old('mahasiswa_id', $catatan->mahasiswa_id) == $mhs->id ? 'selected' : '' }}>
                            {{ $mhs->name }}
                        </option>
                    @endforeach
                </select>

                @error('mahasiswa_id')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="catatan">Isi Catatan Bimbingan</label>

                <textarea
                    name="catatan"
                    id="catatan"
                    placeholder="Tuliskan arahan, evaluasi, atau perkembangan mahasiswa..."
                    required>{{ old('catatan', $catatan->catatan) }}</textarea>

                @error('catatan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('dosen-pa.catatan.index') }}" class="btn-kembali">
                    Kembali
                </a>

                <button type="submit" class="btn-simpan-catatan">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </main>
</div>

</body>
</html>
