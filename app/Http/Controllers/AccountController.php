<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

/** Halaman Detail akun / Keamanan: informasi akun dan ganti sandi. */
class AccountController extends Controller
{
    public function show()
    {
        return view('account.show', ['user' => auth()->user()]);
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
}
