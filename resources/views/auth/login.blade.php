<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — JobTrust</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f8fafc; color: #001040; }
        .card { max-width: 420px; margin: 64px auto; padding: 32px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 16, 64, 0.08); }
        label { display: block; font-size: 14px; font-weight: 600; margin-top: 12px; }
        input { width: 100%; box-sizing: border-box; padding: 10px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 8px; }
        button { width: 100%; margin-top: 20px; padding: 11px; border: 0; border-radius: 8px; background: #0060D0; color: #fff; font-weight: 600; cursor: pointer; }
        .errors { background: #fef2f2; color: #991b1b; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; font-size: 14px; }
    </style>
</head>
<body>
    <main class="card">
        <img src="{{ asset('images/logo_jobtrust.png') }}" alt="JobTrust" style="height:36px;">
        <h1>Masuk ke JobTrust</h1>

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Kata Sandi</label>
            <input id="password" name="password" type="password" required>

            <button type="submit">Masuk</button>
        </form>

        <p style="margin-top:16px;font-size:14px;">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    </main>
</body>
</html>
