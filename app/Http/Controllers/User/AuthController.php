<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\WelcomeUser;
use GuzzleHttp\Client;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // ---------- LOGIN ----------
    public function index()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('beranda');
        }

        return view('user.login');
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

            $pesan = 'Login berhasil! Selamat datang, ' . Auth::user()->name
                   . ' (' . ucfirst(Auth::user()->role) . ').';

            return $this->arahkan(Auth::user(), $pesan);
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

    // ---------- REGISTRASI (EMAIL 1: LINK RESET PASSWORD) ----------
    public function register()
    {
        if (Auth::check()) {
            return redirect()->route('beranda');
        }

        return view('user.register');
    }

    public function registerProses(Request $request)
    {
        $request->validate([
            'name'     => 'required|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required'      => 'Name wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan',
        ]);

        $pesan = 'Registrasi berhasil! Anda terdaftar sebagai Pelanggan. Silakan login.';

        try {
            $token = Password::createToken($user);
            $user->notify(new ResetPasswordNotification($token, true));
            $pesan .= ' Link untuk mengatur password sudah dikirim ke email Anda.';
        } catch (\Throwable $e) {
            report($e);
            $pesan .= ' (Email gagal dikirim.)';
        }

        return redirect()->route('login')->with('success', $pesan);
    }

    // ---------- LUPA PASSWORD: MINTA LINK ----------
    public function lupaPassword()
    {
        return view('user.lupa-password');
    }

    public function lupaPasswordProses(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withErrors(['email' => 'Email gagal dikirim. Periksa konfigurasi email.'])
                ->onlyInput('email');
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Link reset password sudah dikirim ke email Anda.');
        }

        $pesan = match ($status) {
            Password::RESET_THROTTLED => 'Terlalu sering meminta link. Coba lagi dalam 1 menit.',
            Password::INVALID_USER    => 'Email tidak terdaftar.',
            default                   => 'Link reset gagal dikirim. Silakan coba lagi.',
        };

        return back()->withErrors(['email' => $pesan])->onlyInput('email');
    }

    // ---------- RESET PASSWORD: DARI LINK DI EMAIL ----------
    public function resetPassword(Request $request, string $token)
    {
        return view('user.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPasswordProses(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Password berhasil diatur. Silakan login dengan password baru.');
        }

        return back()
            ->withErrors(['email' => 'Link tidak valid atau sudah kedaluwarsa. Silakan minta link baru.'])
            ->onlyInput('email');
    }

    // ---------- LOGIN DENGAN GOOGLE ----------
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->stateless()
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')
                ->setHttpClient(new Client(['verify' => false]))
                ->stateless()
                ->user();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->withErrors(['email' => 'Login dengan Google gagal. Silakan coba lagi.']);
        }

        $user = User::where('email', $googleUser->email)->first();
        $baru = false;

        if (! $user) {
            $user = User::create([
                'name'     => $googleUser->name ?? $googleUser->email,
                'email'    => $googleUser->email,
                'password' => Hash::make(Str::random(32)),
                'role'     => 'pelanggan',
            ]);
            $baru = true;
        }

        Auth::login($user);
        $request->session()->regenerate();

        $pesan = 'Login dengan Google berhasil! Selamat datang, ' . $user->name
               . ' (' . ucfirst($user->role) . ').';

        if ($baru) {
            try {
                $user->notify(new WelcomeUser());
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $this->arahkan($user, $pesan);
    }

    // ---------- BANTUAN ----------
    private function arahkan(User $user, string $pesan)
    {
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'))->with('success', $pesan);
        }

        return redirect()->intended(route('beranda'))->with('success', $pesan);
    }
}
