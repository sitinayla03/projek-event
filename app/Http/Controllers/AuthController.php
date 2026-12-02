<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($cred, $r->boolean('remember'))) {
            $r->session()->regenerate();
            if (Auth::user()->isStaff()) ActivityLog::record('auth.login', 'Login ke sistem');
            return redirect()->intended(Auth::user()->isStaff() ? route('admin.dashboard') : route('events.index'));
        }
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        Auth::login(User::create($data + ['role' => 'peserta']));
        return redirect()->route('events.index')->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('events.index');
    }
}
