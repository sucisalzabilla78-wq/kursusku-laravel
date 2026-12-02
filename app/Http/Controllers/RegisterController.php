<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // Tampilkan halaman register
    public function showForm()
    {
        return view('register');
    }

    // Proses register
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required'     => 'Nama harus diisi!',
            'email.required'    => 'Email harus diisi!',
            'email.email'       => 'Format email tidak valid!',
            'email.unique'      => 'Email sudah terdaftar!',
            'password.required' => 'Password harus diisi!',
            'password.min'      => 'Password minimal 6 karakter!',
            'password.confirmed'=> 'Konfirmasi password tidak cocok!',
        ]);

        // Simpan user ke database
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Login otomatis setelah register
        Auth::login($user);

        // Redirect ke halaman dashboard atau home
        return redirect('/')->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name);
    }
}