<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class PasswordResetController extends Controller
{
    /** Jeda minimal (detik) sebelum tautan reset boleh diminta lagi untuk email yang sama. */
    public const COOLDOWN = 60;

    public static function cooldownKey(string $email): string
    {
        return 'password-reset-link:'.Str::lower(trim($email));
    }

    /** Sisa detik sebelum boleh minta tautan lagi (0 = boleh sekarang). Sama untuk email terdaftar maupun tidak. */
    public static function secondsLeft(string $email): int
    {
        $key = self::cooldownKey($email);

        return RateLimiter::tooManyAttempts($key, 1) ? RateLimiter::availableIn($key) : 0;
    }

    public static function startCooldown(string $email): void
    {
        RateLimiter::hit(self::cooldownKey($email), self::COOLDOWN);
    }

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        $wait = self::secondsLeft($data['email']);
        if ($wait > 0) {
            $message = "Please wait {$wait} seconds before requesting another link.";

            return $request->expectsJson()
                ? response()->json(['message' => $message, 'retry_after' => $wait], 429)
                : back()->withErrors(['email' => $message])->onlyInput('email');
        }

        PasswordBroker::sendResetLink(['email' => $data['email']]);
        self::startCooldown($data['email']);

        // Jawaban sama untuk email terdaftar atau tidak, supaya email orang lain tidak bisa ditebak
        $message = 'If that email is registered, we have sent a password reset link to it.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'retry_after' => self::COOLDOWN])
            : back()->with('status', $message);
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $status = PasswordBroker::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === PasswordBroker::PASSWORD_RESET) {
            // User yang sedang login (reset lewat halaman Account details) tetap login.
            if (auth()->check()) {
                return redirect()->route('account')->with('status', 'Your password has been reset.');
            }

            return redirect()->route('login')->with('status', 'Your password has been reset. You can log in now.');
        }

        return back()->withErrors(['email' => __($status)])->onlyInput('email');
    }
}
