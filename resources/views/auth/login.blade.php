<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengajuan Barang</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f1f5f9; color: #1e293b; font-family: Inter, Arial, sans-serif; }
        .login-card { width: min(420px, calc(100% - 32px)); padding: 34px; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 12px 30px rgba(15, 23, 42, .08); }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
        .brand-icon { width: 42px; height: 42px; display: grid; place-items: center; border-radius: 10px; background: #2563eb; color: #fff; font-weight: 700; }
        h1 { margin: 0; font-size: 22px; } p { margin: 6px 0 24px; color: #64748b; font-size: 13px; }
        label { display: block; margin: 16px 0 7px; font-size: 13px; font-weight: 600; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
        input:focus { outline: 2px solid #bfdbfe; border-color: #2563eb; }
        .remember { display: flex; align-items: center; gap: 8px; margin: 16px 0 20px; font-size: 13px; color: #475569; }
        .remember input { width: auto; } button { width: 100%; padding: 12px; border: 0; border-radius: 8px; background: #2563eb; color: #fff; font-weight: 700; cursor: pointer; }
        .back-link { display: block; margin-top: 12px; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; color: #475569; font-size: 14px; font-weight: 600; text-align: center; }
        .back-link:hover { background: #f8fafc; color: #1e293b; }
        .error { padding: 10px 12px; border-radius: 8px; background: #fef2f2; color: #b91c1c; font-size: 13px; }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="brand"><div class="brand-icon">PB</div><div><h1>Sistem Pengajuan Barang</h1><p style="margin: 3px 0 0">Masuk untuk melanjutkan</p></div></div>
        @if ($errors->any()) <div class="error">{{ $errors->first() }}</div> @endif
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="username">Username</label>
            <input id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            <label class="remember"><input type="checkbox" name="remember" value="1" checked> Tetap masuk di perangkat ini</label>
            <button type="submit">Masuk</button>
        </form>
        <a href="{{ route('dashboard') }}" class="back-link">Kembali ke Form Pengajuan</a>
    </main>
</body>
</html>
