<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'phone'   => 'nullable|string|max:20',
            'jabatan' => 'nullable|string|max:100',
            'alamat'  => 'nullable|string',
            'bio'     => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return redirect()->route('profile.index')
            ->with('success', 'Profil berhasil disimpan!');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->route('profile.index')
                ->with('error', 'Password saat ini salah.');
        }

        $validated = $request->validate([
            'new_password' => [
                'required',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
                'confirmed',
            ],
        ]);

        $user->update(['password' => Hash::make($validated['new_password'])]);

        return redirect()->route('profile.index')
            ->with('success', 'Password berhasil diganti!');
    }
}