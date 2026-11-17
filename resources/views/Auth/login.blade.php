<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login — Klinik Sehat Bersama</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: grid;
            place-items: center;
            background: #fff;
            color: #292929;
            font-family: Arial, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 456px;
            padding: 25px 40px 32px;
            border: 2px solid #777;
            border-radius: 10px;
            background: #fff;
        }
        .brand { margin-bottom: 17px; text-align: center; }
        .brand-mark {
            width: 64px;
            height: 60px;
            margin: 0 auto 17px;
            border: 1px solid #888;
            border-radius: 6px;
            background:
                linear-gradient(135deg, transparent 49.3%, #c7c7c7 50%, transparent 50.7%),
                linear-gradient(45deg, transparent 49.3%, #c7c7c7 50%, transparent 50.7%);
        }
        h1 { margin: 0 0 7px; font-size: 18px; line-height: 1.3; }
        .sub { margin: 0; color: #777; font-size: 14px; }
        label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: 700; }
        input {
            width: 100%;
            height: 40px;
            margin-bottom: 17px;
            padding: 8px 12px;
            border: 2px solid #999;
            border-radius: 5px;
            background: #fff;
            font: inherit;
        }
        input:focus { outline: 2px solid #555; outline-offset: 2px; }
        button {
            width: 100%;
            min-height: 40px;
            margin-top: 11px;
            border: 0;
            border-radius: 5px;
            background: #292929;
            color: #fff;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        button:hover { background: #111; }
        .error {
            margin-bottom: 16px;
            padding: 10px 12px;
            border: 1px solid #fecaca;
            border-radius: 5px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 13px;
        }
        @media (max-width: 480px) {
            .card { padding: 24px; }
            h1 { font-size: 17px; }
        }
    </style>
</head>
<body>
    <form class="card" method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <header class="brand">
            <div class="brand-mark" aria-hidden="true"></div>
            <h1>Klinik Pratama "Sehat Bersama"</h1>
            <p class="sub">Login Admin, Petugas, dan Dokter</p>
        </header>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <label for="username">Username</label>
        <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="username" autocomplete="username" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>

        <button type="submit">Masuk</button>
    </form>
</body>
</html>