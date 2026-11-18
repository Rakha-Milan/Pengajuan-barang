<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi pengguna dengan fitur Remember Me (Tetap Masuk).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember', true);

        if (Auth::attempt($credentials + ['role' => 'admin'], $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            return redirect()->intended(route('dashboard'))
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return back()
            ->withInput($request->only('username', 'remember'))
            ->withErrors([
                'username' => 'Username atau password yang Anda masukkan tidak sesuai.',
            ]);
    }

    /**
     * Proses logout dan pembersihan sesi serta cookie remember me.
     */
    public function logout(Request $request)
    {
        $recaller = Auth::getRecallerName();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Hapus cookie remember me jika ada
        if (Cookie::has($recaller)) {
            Cookie::queue(Cookie::forget($recaller));
        }

        return redirect()->route('dashboard')
            ->with('info', 'Anda telah berhasil keluar dari sistem.');
    }
}
