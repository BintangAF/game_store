<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (
            $ori_password = DB::table('users')
            ->where($field, $data['login'])
            ->value('password')
        ) {
            if (Hash::check($data['password'], $ori_password)) {
                $role_id = DB::table('users')->where($field, $data['login'])->value('role_id');

                if ($role_id == 1) {
                    return back()->withErrors([
                        'login' => 'Incorrect email/username or password',
                    ])->onlyInput('login');
                }
            }
        }

        if (
            Auth::attempt(
                [
                    $field => $data['login'],
                    'password' => $data['password'],
                ],
                $request->boolean('remember')
            )
        ) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['login' => 'Incorrect email/username or password'])->onlyInput('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:40', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role_id' => 2,
        ]);

        $user->sendEmailVerificationNotification();
        EmailVerificationController::startCooldown($user);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('status', 'Account created. We sent a verification link to your email.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
