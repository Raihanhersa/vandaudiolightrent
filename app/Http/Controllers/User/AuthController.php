<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
{
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('beranda');
    }

    return view('user.login');
}

public function register()
{
    if (Auth::check()) {
        return redirect()->route('beranda');
    }

    return view('user.register');
}

   public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ], [
        'email.required'    => 'Email wajib diisi.',
        'email.email'       => 'Format email tidak valid.',
        'password.required' => 'Password wajib diisi.',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        $pesan = 'Login berhasil! Selamat datang, ' . Auth::user()->name . '.';

        if (Auth::user()->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'))->with('success', $pesan);
        }

        return redirect()->intended(route('beranda'))->with('success', $pesan);
    }

    return back()
        ->withErrors(['email' => 'Email atau password salah'])
        ->onlyInput('email');
}
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')->with('success', 'Anda telah logout.');
}
}
