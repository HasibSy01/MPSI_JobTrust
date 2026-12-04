<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JobTrust — Sistem Informasi Lowongan Kerja & Auto-Screening CV</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f8fafc; color: #001040; }
        .container { max-width: 720px; margin: 64px auto; padding: 32px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 16, 64, 0.08); }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .brand img { height: 42px; }
        .actions { display: flex; gap: 12px; margin-top: 24px; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; }
        .btn-primary { background: #0060D0; color: #fff; }
        .btn-outline { border: 1px solid #103080; color: #103080; }
    </style>
</head>
<body>
    <main class="container">
        <div class="brand">
            <img src="{{ asset('images/logo_jobtrust.png') }}" alt="JobTrust">
            <h1>JobTrust</h1>
        </div>
        <p>Sistem Informasi Lowongan Kerja dengan Auto-Screening CV (Placeholder Fase 1).</p>
        <div class="actions">
            @auth
                <a class="btn btn-primary" href="{{ route(auth()->user()->dashboardRoute()) }}">Ke Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="background:none;cursor:pointer;">Keluar</button>
                </form>
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn-outline" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </main>
</body>
</html>
