<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public static function home($user): string
    {
        return $user->role === 'admin' ? route('admin.dashboard') : route('petani.dashboard');
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect(self::home(Auth::user()));
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($cred, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect(self::home(Auth::user()));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect(self::home(Auth::user()));
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge(['role' => 'petani']); // FORCE-PETANI
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'nullable',
        ]);

        User::create($data);

        return redirect()->route('login')->with('status', 'Akun berhasil dibuat. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}