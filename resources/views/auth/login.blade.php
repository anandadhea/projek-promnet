<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Login SIMAP</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @vite('resources/js/login.js')
</head>
<body>

    <div class="login-container">
        <img src="{{ asset('images/background.png') }}"alt=""class="login-background">
        <div class="circuit-decoration circuit-left"></div>
        <div class="circuit-decoration circuit-right"></div>

        <div class="login-header">

            <img src="{{ asset('images/logo-kemakom.png') }}" alt="Logo Kemakom" class="login-logo">

            <h1>SIMAP</h1>

            <p>Sistem Informasi Pendataan dan Monitoring Aktivitas Mahasiswa</p>
            <p>Program Studi Pendidikan Ilmu Komputer</p>
            <p>Universitas Pendidikan Indonesia</p>

        </div>

        <div class="login-form">

            <h2>Selamat Datang di SIMAP!</h2>
            <p>Silakan masuk menggunakan akun Anda.</p>

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>

                    <input type="email" id="email" name="email" placeholder="Masukkan email Anda" value="{{ old('email') }}" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-container">
                        <input type="password" id="password" name="password" placeholder="Masukkan password Anda" autocomplete="current-password" required>

                        <button type="button" id="togglePassword">
                            Lihat
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="error-message">
                        {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit">
                    Masuk
                </button>

            </form>

        </div>

    </div>

</body>
</html>
