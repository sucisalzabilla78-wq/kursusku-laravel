<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $courses = $query->orderBy('id')->get();
        $totalKursus = Course::count();
        $kursusOpen = Course::where('status', 'open')->count();

        return view('course.index', compact('courses', 'totalKursus', 'kursusOpen'));
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:courses,kode',
            'nama' => 'required|string|max:150',
            'biaya' => 'required|numeric|min:0',
            'kuota' => 'required|integer|min:1',
            'tanggal_mulai' => 'required|date',
            'status' => 'required|in:open,closed',
        ]);

        Course::create($validated);

        return redirect()->route('course.index')->with('success', 'Data kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        return view('course.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('course.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:courses,kode,' . $course->id,
            'nama' => 'required|string|max:150',
            'biaya' => 'required|numeric|min:0',
            'kuota' => 'required|integer|min:1',
            'tanggal_mulai' => 'required|date',
            'status' => 'required|in:open,closed',
        ]);

        $course->update($validated);

        return redirect()->route('course.index')->with('success', 'Data kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('course.index')->with('success', 'Data kursus berhasil dihapus.');
    }
}