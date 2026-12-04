<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — JobTrust</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f8fafc; color: #001040; }
        .card { max-width: 480px; margin: 48px auto; padding: 32px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 16, 64, 0.08); }
        label { display: block; font-size: 14px; font-weight: 600; margin-top: 12px; }
        input, select, textarea { width: 100%; box-sizing: border-box; padding: 10px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 8px; }
        button { width: 100%; margin-top: 20px; padding: 11px; border: 0; border-radius: 8px; background: #0060D0; color: #fff; font-weight: 600; cursor: pointer; }
        .errors { background: #fef2f2; color: #991b1b; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; font-size: 14px; }
    </style>
</head>
<body>
    <main class="card">
        <img src="{{ asset('images/logo_jobtrust.png') }}" alt="JobTrust" style="height:36px;">
        <h1>Daftar Akun JobTrust</h1>

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label for="role">Peran Akun</label>
            <select id="role" name="role" required>
                <option value="pencari_kerja" @selected(old('role', 'pencari_kerja') === 'pencari_kerja')>Pencari Kerja</option>
                <option value="perusahaan" @selected(old('role') === 'perusahaan')>Perusahaan</option>
            </select>

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>

            <label for="password">Kata Sandi</label>
            <input id="password" name="password" type="password" minlength="8" required>

            <label for="nama_lengkap">Nama Lengkap (Pencari Kerja)</label>
            <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap') }}">

            <label for="domisili">Domisili (Pencari Kerja)</label>
            <input id="domisili" name="domisili" type="text" value="{{ old('domisili') }}">

            <label for="pendidikan_terakhir">Pendidikan Terakhir (Pencari Kerja)</label>
            <select id="pendidikan_terakhir" name="pendidikan_terakhir">
                <option value="">-- Pilih --</option>
                @foreach (['SMA/SMK', 'D3', 'S1', 'S2', 'S3'] as $jenjang)
                    <option value="{{ $jenjang }}" @selected(old('pendidikan_terakhir') === $jenjang)>{{ $jenjang }}</option>
                @endforeach
            </select>

            <label for="nama_perusahaan">Nama Perusahaan (Perusahaan)</label>
            <input id="nama_perusahaan" name="nama_perusahaan" type="text" value="{{ old('nama_perusahaan') }}">

            <label for="bidang_industri">Bidang Industri (Perusahaan)</label>
            <input id="bidang_industri" name="bidang_industri" type="text" value="{{ old('bidang_industri') }}">

            <label for="alamat">Alamat (Perusahaan)</label>
            <textarea id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>

            <button type="submit">Daftar</button>
        </form>

        <p style="margin-top:16px;font-size:14px;">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
    </main>
</body>
</html>
