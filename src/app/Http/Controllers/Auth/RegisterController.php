<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Memproses data pendaftaran (validasi dan penyimpanan ke database).
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // 'phone' => ['required', 'string', 'max:15'],
            // 'province' => ['required', 'string', 'max:100'],
            // 'city' => ['required', 'string', 'max:100'],
            // 'address' => ['required', 'string', 'max:255'],
        ]);

        // 2. Simpan User Baru ke Database
        $user = User::create([
            'username' => $request->username,
            'fullname' => $request->fullname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'phone' => $request->phone,
            // 'province' => $request->province,
            // 'city' => $request->city,
            // 'address' => $request->address,
            
            // Anda mungkin perlu menambahkan kolom 'role' atau 'is_admin' di sini
        ]);

        // 3. (Opsional) Langsung Login setelah Daftar
        // auth()->login($user);

        // 4. Redirect ke halaman yang diinginkan
        return redirect()->route('login')->with('status', 'Pendaftaran berhasil! Silakan Login.');
    }
}
