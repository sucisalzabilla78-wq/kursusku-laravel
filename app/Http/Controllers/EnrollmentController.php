<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Tampilkan daftar enrollment
     */
    public function index()
    {
        $user = auth()->user();
        $enrollments = Enrollment::with(['course', 'user'])->latest()->get();
        
        return view('enrollment.index', compact('enrollments', 'user'));
    }

    /**
     * Tampilkan form tambah enrollment
     */
    public function create()
    {
        $user = auth()->user();
        return view('enrollment.create', compact('user'));
    }

    /**
     * Simpan enrollment baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'user_id' => 'required|exists:users,id',
        ]);

        Enrollment::create($request->all());

        return redirect('/enrollments')->with('success', 'Enrollment berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail enrollment
     */
    public function show(Enrollment $enrollment)
    {
        $user = auth()->user();
        $enrollment->load(['course', 'user']);
        
        return view('enrollment.show', compact('enrollment', 'user'));
    }

    /**
     * Tampilkan form edit enrollment
     */
    public function edit(Enrollment $enrollment)
    {
        $user = auth()->user();
        return view('enrollment.edit', compact('enrollment', 'user'));
    }

    /**
     * Update enrollment
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $enrollment->update($request->all());

        return redirect('/enrollments')->with('success', 'Enrollment berhasil diperbarui!');
    }

    /**
     * Hapus enrollment
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect('/enrollments')->with('success', 'Enrollment berhasil dihapus!');
    }

    /**
     * Preview enrollment
     */
    public function preview(Enrollment $enrollment)
    {
        $user = auth()->user();
        $enrollment->load(['course', 'user']);
        
        return view('enrollment.preview', compact('enrollment', 'user'));
    }
}