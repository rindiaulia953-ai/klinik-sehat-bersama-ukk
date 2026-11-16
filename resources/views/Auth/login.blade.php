<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login — Klinik Sehat Bersama</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #f1f5f9; display: grid; place-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,.08); width: 100%; max-width: 380px; }
        h1 { margin: 0 0 .25rem; font-size: 1.25rem; }
        p.sub { color: #64748b; margin: 0 0 1.5rem; font-size: .875rem; }
        label { display: block; font-size: .85rem; color: #334155; margin-bottom: .35rem; }
        input { width: 100%; padding: .65rem .75rem; border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 1rem; font-size: .95rem; }
        input:focus { outline: 2px solid #2563eb; border-color: transparent; }
        button { width: 100%; padding: .75rem; background: #2563eb; color: #fff; border: 0; border-radius: 8px; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .error { background: #fee2e2; color: #991b1b; padding: .6rem .8rem; border-radius: 6px; font-size: .85rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <form class="card" method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <h1>Klinik Sehat Bersama</h1>
        <p class="sub">Masuk untuk Admin / Petugas / Dokter</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <label>Username</label>
        <input type="text" name="username" value="{{ old('username') }}" required autofocus>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>
</body>
</html>