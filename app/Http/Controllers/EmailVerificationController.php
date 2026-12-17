<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class EmailVerificationController extends Controller
{
    /** Jeda minimal (detik) sebelum email verifikasi boleh dikirim ulang. */
    public const COOLDOWN = 60;

    public static function cooldownKey(MustVerifyEmail $user): string
    {
        return 'verification-email:'.$user->getKey();
    }

    /** Sisa detik sebelum tombol kirim ulang aktif (0 = boleh sekarang). */
    public static function secondsLeft(MustVerifyEmail $user): int
    {
        $key = self::cooldownKey($user);

        return RateLimiter::tooManyAttempts($key, 1) ? RateLimiter::availableIn($key) : 0;
    }

    /** Dipanggil setelah email verifikasi terkirim, memulai hitung mundur. */
    public static function startCooldown(MustVerifyEmail $user): void
    {
        RateLimiter::hit(self::cooldownKey($user), self::COOLDOWN);
    }

    public function notice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('home');
        }

        return view('auth.verify-email', ['cooldown' => self::secondsLeft($request->user())]);
    }

    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect()->route('home')->with('status', 'Your email has been verified.');
    }

    public function send(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Your email is already verified.', 'redirect' => route('home')])
                : redirect()->route('home');
        }

        $wait = self::secondsLeft($user);
        if ($wait > 0) {
            $message = "Please wait {$wait} seconds before requesting another email.";

            return $request->expectsJson()
                ? response()->json(['message' => $message, 'retry_after' => $wait], 429)
                : back()->withErrors(['email' => $message]);
        }

        $user->sendEmailVerificationNotification();
        self::startCooldown($user);

        $message = 'A new verification link has been sent to your email.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'retry_after' => self::COOLDOWN])
            : back()->with('status', $message);
    }
}
