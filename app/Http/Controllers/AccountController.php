<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Validation\Rules\Password;

/** Halaman Detail akun / Keamanan: informasi akun dan ganti sandi. */
class AccountController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        return view('account.show', [
            'user' => $user,
            'resetCooldown' => PasswordResetController::secondsLeft($user->email),
        ]);
    }

    /** Ganti sandi. Hanya berhasil bila sandi saat ini benar. */
    public function updatePassword(Request $request)
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8), 'different:current_password'],
        ], [
            'current_password.current_password' => 'The current password is incorrect.',
            'password.different' => 'The new password must be different from the current password.',
        ]);

        auth()->user()->update(['password' => $data['password']]); // di-hash otomatis oleh cast 'hashed'

        return redirect()->route('account')->with('status', 'Password changed successfully.');
    }

    /** Lupa sandi saat login: kirim tautan reset ke email akun sendiri (jeda 60 detik). */
    public function sendResetLink(Request $request)
    {
        $user = $request->user();

        $wait = PasswordResetController::secondsLeft($user->email);
        if ($wait > 0) {
            $message = "Please wait {$wait} seconds before requesting another link.";

            return $request->expectsJson()
                ? response()->json(['message' => $message, 'retry_after' => $wait], 429)
                : back()->withErrors(['reset_link' => $message]);
        }

        $status = PasswordBroker::sendResetLink(['email' => $user->email]);

        if ($status !== PasswordBroker::RESET_LINK_SENT) {
            $throttled = $status === PasswordBroker::RESET_THROTTLED;
            $message = $throttled
                ? 'Please wait a minute before requesting another link.'
                : 'We could not send the reset link. Please try again later.';

            return $request->expectsJson()
                ? response()->json(['message' => $message, 'retry_after' => $throttled ? PasswordResetController::COOLDOWN : null], $throttled ? 429 : 500)
                : back()->withErrors(['reset_link' => $message]);
        }

        PasswordResetController::startCooldown($user->email);
        $message = 'We sent a password reset link to '.$user->email.'.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'retry_after' => PasswordResetController::COOLDOWN])
            : back()->with('status', $message);
    }
}
