<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman registrasi
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registrasi user baru
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'npp' => 'required|string|unique:users,npp',
            'unit_kerja' => 'required|string|max:255',
            'role' => 'required|in:asesor,asesi',
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'npp' => $validated['npp'],
            'unit_kerja' => $validated['unit_kerja'],
            'role' => $validated['role'],
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil!');
    }

    /**
     * Menampilkan halaman login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login dengan NPP dan password
     */
    public function login(Request $request)
    {
        $request->validate([
            'npp' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('npp', $request->npp)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'npp' => ['NPP atau password yang Anda masukkan salah.'],
            ]);
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', 'Login berhasil!');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }
}

