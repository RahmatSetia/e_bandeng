<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAuthController extends Controller
{

    // // Agar user yang sudah login tidak bisa mengakses halaman ini
    // public function __construct()
    // {
    //     $this->middleware('guest')->except('logout');
    // }
    //showlogin
    public function showLogin()
    {
        return view('auth.user_login');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            // Menggunakan 'username' sebagai kolom untuk otentikasi
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Secara default, Laravel menggunakan kolom 'email' untuk otentikasi.
        // Kita harus menentukan bahwa kita menggunakan 'username'.
        $fieldType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$fieldType => $request->username, 'password' => $request->password], $request->filled('remember'))) {

            // Otentikasi Berhasil
            $request->session()->regenerate();

            // Redirect ke halaman yang diinginkan (setelah login, pergi ke halaman produk)
            return redirect()->intended(route('products'));
        }

        // Otentikasi Gagal
        return back()->withErrors([
            'username' => 'Username atau Password salah.',
        ])->onlyInput('username');
    }

    /**
     * Melakukan proses logout.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('home')); // Kembali ke halaman utama
    }
}
