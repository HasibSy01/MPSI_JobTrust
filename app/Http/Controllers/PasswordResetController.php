<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    private const MAX_ATTEMPTS_PER_MINUTE = 5;

    private const GENERIC_SENT_MESSAGE = 'Jika alamat email tersebut terdaftar dan aktif di JobTrust, kami telah mengirimkan tautan untuk mengatur ulang kata sandi Anda (berlaku 60 menit).';

    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        $email = mb_strtolower(trim((string) $request->validated('email')));
        $throttleKey = $this->throttleKey($email, (string) $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS_PER_MINUTE)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Terlalu banyak permintaan atur ulang kata sandi. Silakan coba lagi dalam {$seconds} detik.",
                ]);
        }

        RateLimiter::hit($throttleKey, 60);

        $user = User::query()->where('email', $email)->first();
        $demoResetUrl = null;

        // Anti-User Enumeration & NFR-01: Hanya terbitkan token untuk akun terdaftar dan aktif
        if ($user !== null && $user->aktif) {
            $token = Password::broker()->createToken($user);
            $user->notify(new ResetPasswordNotification($token));

            if (app()->isLocal() && config('mail.default') === 'log') {
                $demoResetUrl = route('password.reset', [
                    'token' => $token,
                    'email' => $user->email,
                ]);
            }
        }

        $redirect = back()->with('success', self::GENERIC_SENT_MESSAGE);

        if ($demoResetUrl !== null) {
            $redirect->with('demo_reset_url', $demoResetUrl);
        }

        return $redirect;
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', old('email', '')),
        ]);
    }

    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        $email = mb_strtolower(trim((string) $request->validated('email')));
        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Tautan atur ulang kata sandi tidak valid atau telah kedaluwarsa.',
                ]);
        }

        // NFR-01: Tolak reset untuk akun nonaktif & hapus token jika ada
        if (! $user->aktif) {
            Password::broker()->deleteToken($user);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Akun Anda tidak aktif dan tidak dapat mengatur ulang kata sandi.',
                ]);
        }

        $credentials = [
            'email' => $email,
            'password' => $request->validated('password'),
            'password_confirmation' => $request->validated('password_confirmation'),
            'token' => $request->validated('token'),
        ];

        $status = Password::broker()->reset(
            $credentials,
            function (User $resetUser, string $newPassword) use ($request): void {
                DB::transaction(function () use ($resetUser, $newPassword, $request): void {
                    $resetUser->forceFill([
                        'password' => Hash::make($newPassword),
                        'remember_token' => Str::random(60),
                    ])->save();

                    $this->auditLogService->record(
                        user: $resetUser,
                        aktorModul: 'Autentikasi',
                        aksi: 'reset_password',
                        aktivitasHasil: "Kata sandi akun {$resetUser->email} berhasil diatur ulang.",
                        target: $resetUser->email,
                        entitas: 'users',
                        entitasId: $resetUser->id,
                        statusBadge: 'Password Diubah',
                        metadata: ['ip' => $request->ip()],
                    );

                    $this->auditLogService->notify(
                        user: $resetUser,
                        judul: 'Kata Sandi Berhasil Diatur Ulang',
                        pesan: 'Kata sandi akun JobTrust Anda baru saja diperbarui. Jika Anda tidak melakukan perubahan ini, segera hubungi Admin.',
                        tipe: 'sistem',
                        tautan: '/masuk',
                    );
                });
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            RateLimiter::clear($this->throttleKey($email, (string) $request->ip()));

            return redirect()
                ->route('login')
                ->with('success', 'Kata sandi baru berhasil disimpan. Silakan masuk menggunakan kata sandi baru Anda.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Tautan atur ulang kata sandi tidak valid atau telah kedaluwarsa.',
            ]);
    }

    private function throttleKey(string $email, string $ip): string
    {
        return 'password-reset|'.sha1($email.'|'.$ip);
    }
}
