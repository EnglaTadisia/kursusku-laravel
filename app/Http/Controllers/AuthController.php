<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ========================================
    // MENAMPILKAN HALAMAN LOGIN
    // ========================================

    public function login()
    {
        return view('auth.login');
    }


    // ========================================
    // PROSES LOGIN ADMIN DAN OPERATOR
    // ========================================

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = $request->username;

        // Mencari akun berdasarkan username atau email
        $user = User::where('email', $identifier)
            ->orWhere('username', $identifier)
            ->first();

        // Memeriksa akun
        if (!$user || $user->status !== 'aktif') {

            return back()
                ->withErrors([
                    'username' => 'Akun tidak ditemukan atau tidak aktif.',
                ])
                ->onlyInput('username');
        }

        // Memeriksa password
        if (!Auth::attempt([
            'email' => $user->email,
            'password' => $request->password,
        ], $request->boolean('remember'))) {

            return back()
                ->withErrors([
                    'username' => 'Username/email atau password salah.',
                ])
                ->onlyInput('username');
        }

        // Memperbarui session
        $request->session()->regenerate();

        // Memperbarui waktu login terakhir
        $user->update([
            'last_login_at' => now(),
        ]);

        // Mengarahkan berdasarkan role
        if ($user->role === 'admin') {

            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang Admin!');
        }

        if ($user->role === 'operator') {

            return redirect()->route('operator.dashboard')
                ->with('success', 'Selamat datang Operator!');
        }

        // Jika role tidak dikenali
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'username' => 'Role akun tidak dikenali.',
            ]);
    }


    // ========================================
    // HALAMAN INFORMASI AKUN
    // ========================================

    public function profile()
    {
        return view('account.profile', [
            'user' => Auth::user()
        ]);
    }


    // ========================================
    // PROSES GANTI PASSWORD
    // ========================================

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^a-zA-Z0-9]/',
            ],
        ]);

        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with(
            'success',
            'Password berhasil diperbarui!'
        );
    }


    // ========================================
    // LOGOUT
    // ========================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
