<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $user = User::query()
            ->where('email', $credentials['email'])
            ->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Email atau kata sandi tidak sesuai.',
                ]);
        }

        if (! $user->aktif) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Akun Anda telah dinonaktifkan dan tidak dapat masuk ke sistem.',
                ]);
        }

        Auth::login($user, (bool) ($credentials['remember'] ?? false));
        $request->session()->regenerate();

        return redirect()->intended(route($user->dashboardRoute()));
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $role = $validated['role'];
            $displayName = $role === User::ROLE_PERUSAHAAN
                ? $validated['nama_perusahaan']
                : $validated['nama_lengkap'];

            $user = User::query()->create([
                'name' => $displayName,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $role,
                'aktif' => true,
            ]);

            if ($role === User::ROLE_PERUSAHAAN) {
                $user->perusahaan()->create([
                    'nama_perusahaan' => $validated['nama_perusahaan'],
                    'bidang_industri' => $validated['bidang_industri'],
                    'alamat' => $validated['alamat'],
                    'email_kontak' => $validated['email_kontak'] ?? $validated['email'],
                    'status_verifikasi' => 'Menunggu',
                ]);
            } else {
                $user->pencariKerja()->create([
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'no_telp' => $validated['no_telp'] ?? null,
                    'domisili' => $validated['domisili'] ?? null,
                    'pendidikan_terakhir' => $validated['pendidikan_terakhir'] ?? null,
                    'pengalaman_tahun' => (int) ($validated['pengalaman_tahun'] ?? 0),
                    'daftar_skill' => $validated['daftar_skill'] ?? null,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRoute());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login');
    }
}
