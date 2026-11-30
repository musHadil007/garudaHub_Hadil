<?php

/**
 * =========================================================================
 * QUEST 2: KEAMANAN APLIKASI (APPLICATION SECURITY HARDENING)
 * NAMA    : MUHAMMAD HADIL
 * NIM     : [MASUKKAN_NIM_ANDA_DI_SINI]
 * FOKUS   : SECURE AUTHENTICATION, BCRYPT HASHING, SESSION FIXATION PROTECTION,
 *           DAN ANTI-CSRF
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Autentikasi Pengguna
     * - Menggunakan bcrypt untuk mencocokkan hash password
     * - Mencegah Session Fixation dengan session()->regenerate()
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // Mencegah Session Fixation Attack
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.index')->with('success', 'Selamat datang, ' . $user->name . '.');
            }

            return redirect()->route('dashboard')->with('success', 'Selamat datang, ' . $user->name . '.');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Pendaftaran Akun Baru
     * - Password hashing kuat dengan bcrypt (cost factor default Laravel 12)
     * - Sanitasi nama mencegah stored XSS
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:klien,developer',
        ]);

        $user = User::create([
            'name' => strip_tags($validated['name']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Bcrypt hashing yang kuat
            'role' => $validated['role'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil. Akun Anda telah diamankan!');
    }

    /**
     * Logout Pengguna
     * - Invalidate session & regenerate CSRF token untuk memusnahkan kredensial sesi
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar dengan aman.');
    }
}
