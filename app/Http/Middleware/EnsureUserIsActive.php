<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Ensure the authenticated user account is still active.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null) {
            $freshUser = $user->fresh();

            if ($freshUser === null || ! $freshUser->aktif) {
                Auth::logout();

                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi Admin JobTrust.',
                    ]);
            }
        }

        return $next($request);
    }
}
