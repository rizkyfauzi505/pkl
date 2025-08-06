<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=satoshi@1&display=swap">
</head>
<body>

<div class="login-container">
    <img src="{{ asset('images/profil.png') }}" alt="Logo" class="login-logo">

    <div class="login-box">
        <h2>Masuk</h2>

        @if(session('login_error'))
            <p style="color: red">{{ session('login_error') }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Ini harus "username", karena di controller kamu: $request->validate(['username' => ...]) --}}
            <div>
                <label for="username">Nama / NIP</label>
                <input
                    type="text"
                    name="username"
                    id="username"
                    value="{{ old('username') }}"
                    required
                    placeholder="Masukkan nama atau NIP"
                >
                @error('username')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="password">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    placeholder="Masukkan password"
                >
                @error('password')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="role">Masuk sebagai</label>
                <select name="role" id="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                </select>
                @error('role')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="register-link">Belum punya akun? <a href="{{ url('/register') }}">Daftar</a></p>
    </div>
</div>

</body>
</html>
