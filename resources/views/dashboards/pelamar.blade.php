<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Dashboard Pelamar — JobTrust</title>
</head>
<body style="font-family:system-ui,sans-serif;padding:32px;color:#001040;">
    <h1>Dashboard Pelamar (Placeholder Fase 1)</h1>
    <p>Masuk sebagai: {{ auth()->user()->name }} ({{ auth()->user()->email }}) — Role: {{ auth()->user()->role }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>
