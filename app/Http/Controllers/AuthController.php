<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAX_EMAIL_IP_ATTEMPTS = 5;
    private const EMAIL_IP_DECAY_SECONDS = 60;
    private const MAX_IP_ATTEMPTS = 15;
    private const IP_DECAY_SECONDS = 300;
    private const ALLOWED_ROLES = ['admin', 'cashier'];

    public function __construct(private ActivityLogger $activityLogger)
    {
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $normalizedEmail = Str::lower(trim($validated['email']));
        $ipAddress = (string) $request->ip();
        $emailIpKey = 'login:' . $normalizedEmail . '|' . $ipAddress;
        $ipKey = 'login-ip:' . $ipAddress;

        if (
            RateLimiter::tooManyAttempts($emailIpKey, self::MAX_EMAIL_IP_ATTEMPTS)
            || RateLimiter::tooManyAttempts($ipKey, self::MAX_IP_ATTEMPTS)
        ) {
            $seconds = max(
                RateLimiter::availableIn($emailIpKey),
                RateLimiter::availableIn($ipKey),
                1
            );

            $this->activityLogger->logSystem(
                activity: 'auth.login_locked',
                description: "Akses masuk dikunci sementara untuk email {$normalizedEmail} dari IP {$ipAddress}.",
                newValues: ['email' => $normalizedEmail],
            );

            return back()->withErrors([
                'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        if (filled($validated['website'] ?? null)) {
            RateLimiter::hit($emailIpKey, self::EMAIL_IP_DECAY_SECONDS);
            RateLimiter::hit($ipKey, self::IP_DECAY_SECONDS);

            $this->activityLogger->logSystem(
                activity: 'auth.login_failed',
                description: "Percobaan masuk ditolak (indikasi permintaan otomatis/bot) untuk email {$normalizedEmail} dari IP {$ipAddress}.",
                newValues: ['email' => $normalizedEmail],
            );

            return back()->withErrors([
                'email' => 'Email atau kata sandi salah.',
            ])->onlyInput('email');
        }

        if (Auth::attempt(['email' => $normalizedEmail, 'password' => $validated['password']], $request->boolean('remember'))) {
            $user = Auth::user();

            if (! $user || ! in_array($user->role, self::ALLOWED_ROLES, true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                RateLimiter::hit($emailIpKey, self::EMAIL_IP_DECAY_SECONDS);
                RateLimiter::hit($ipKey, self::IP_DECAY_SECONDS);

                $this->activityLogger->logSystem(
                    activity: 'auth.login_failed',
                    description: "Percobaan masuk ditolak (peran tidak diizinkan) untuk email {$normalizedEmail} dari IP {$ipAddress}.",
                    newValues: ['email' => $normalizedEmail],
                );

                return back()->withErrors([
                    'email' => 'Email atau kata sandi salah.',
                ])->onlyInput('email');
            }

            RateLimiter::clear($emailIpKey);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        RateLimiter::hit($emailIpKey, self::EMAIL_IP_DECAY_SECONDS);
        RateLimiter::hit($ipKey, self::IP_DECAY_SECONDS);

        $this->activityLogger->logSystem(
            activity: 'auth.login_failed',
            description: "Percobaan masuk gagal untuk email {$normalizedEmail} dari IP {$ipAddress}.",
            newValues: ['email' => $normalizedEmail],
        );

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
