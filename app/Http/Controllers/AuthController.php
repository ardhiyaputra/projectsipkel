<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {

    public function showLogin() {
        return auth()->check() ? redirect('/dashboard') : view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:admin,siswa',
            'sub_role' => 'required_if:role,admin|nullable|in:ketua_kelas,wali_kelas',
            'kelas'    => 'required|string|max:50',
            'no_absen' => 'nullable|string|max:10',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'sub_role' => $request->role === 'admin' ? $request->sub_role : null,
            'kelas'    => $request->kelas,
            'no_absen' => $request->no_absen,
        ]);

        Auth::login($user);
        return redirect('/dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di SipKel.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}