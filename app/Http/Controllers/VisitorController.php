<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('visitor.register', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:participants,email',
            'phone'     => 'nullable|string|max:20',
            'photo'     => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'course_id.required' => 'Kursus wajib dipilih.',
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar sebagai participant!',
            'photo.required'     => 'Foto wajib diupload.',
            'photo.mimes'        => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 2MB.',
        ]);

        $photoPath = $request->file('photo')->store('participant_photos', 'public');

        Participant::create([
            'course_id'  => $validated['course_id'],
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'photo_path' => $photoPath,
        ]);

        return redirect()->back()->with('success', '✅ Pendaftaran berhasil! Data Anda telah disimpan.');
    }
}