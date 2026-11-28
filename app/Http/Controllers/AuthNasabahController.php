<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthNasabahController extends Controller
{
    public function showAuthForm()
    {
        return view('auth.ecobank-auth');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai dengan data sistem.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'no_hp'    => 'required|string|max:20',
            'alamat'   => 'required|string|max:255',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'no_hp'    => $validated['no_hp'],
            'alamat'   => $validated['alamat'],
            'role'     => 'nasabah',
            'saldo'    => 0,
            'poin'     => 0,
            'password' => Hash::make($validated['password']),
        ]);

        if (!Auth::check()) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect('/dashboard')
                ->with('success', 'Akun nasabah berhasil dibuat! Selamat datang, ' . $user->name . '.');
        }

        return back()->with('success', 'Nasabah baru "' . $user->name . '" berhasil terdaftar!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah keluar dari sesi.');
    }
}