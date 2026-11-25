<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) 
            ? 'email' 
            : 'username';

        if (Auth::attempt([
            $loginField => $credentials['username'],
            'password' => $credentials['password']
        ])) {
            $request->session()->regenerate();
            $user = Auth::user();
            $role = ucfirst($user->role);
            return redirect()->intended('/dashboard')->with('success', "Selamat datang, {$role} {$user->name}!");
        }

        return back()->withErrors(['username' => 'Username atau password salah.'])->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Anda telah logout.');
    }

    public function dashboard()
    {
        $user = Auth::user();
        return view('dashboard', compact('user'));
    }

    // ===== AKUN STAFF =====
    
    public function staff()
    {
        $user = auth()->user();
        $staffs = User::where('role', '!=', 'mahasiswa')->latest()->get();
        return view('staff.index', compact('user', 'staffs'));
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,dosen',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Staff berhasil ditambahkan!');
    }

    public function deleteStaff($id)
    {
        $staff = User::findOrFail($id);
        
        if ($staff->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }
        
        $staff->delete();
        return back()->with('success', 'Staff berhasil dihapus!');
    }
}