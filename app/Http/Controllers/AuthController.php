<?php

namespace App\Http\Controllers;

use App\Models\Admins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Proses login admin
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admins::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            // Jika request dari API
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Email atau password salah'], 401);
            }

            // Jika request dari web
            return back()->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.'
            ])->withInput();
        }

        // Jika request dari API
        if ($request->expectsJson()) {
            $token = $admin->createToken('admin-token')->plainTextToken;
            return response()->json([
                'message' => 'Login berhasil',
                'token' => $token,
                'admin' => $admin
            ]);
        }

        // Jika request dari web
        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))
                         ->with('success', 'Login berhasil!');
    }

    /**
     * Proses registrasi admin
     */
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $admin = Admins::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // login otomatis setelah daftar
        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Akun berhasil dibuat dan login otomatis!');
    }

    /**
     * Proses logout admin
     */
    public function logout(Request $request)
    {
        // Jika request dari API
        if ($request->expectsJson() && $request->user()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Logout berhasil']);
        }

        // Jika request dari web
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }
}
