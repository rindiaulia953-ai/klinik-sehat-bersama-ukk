<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login — Klinik Sehat Bersama</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-page">
    <form class="auth-card" method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <header class="auth-brand">
            <h1>Klinik Sehat Bersama</h1>
            <p class="sub">Login Admin, Petugas, dan Dokter</p>
        </header>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="form-stack">
            <div class="form-group">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="username" autocomplete="username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary auth-submit">Masuk</button>
    </form>
</body>
</html>