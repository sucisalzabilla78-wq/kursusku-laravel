<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCourseController extends Controller
{
    // ============================================
    // CRUD COURSE
    // ============================================

    /**
     * Tampilkan daftar kursus dengan pencarian & filter
     */
    public function index(Request $request)
    {
        $query = Course::query();

        // Pencarian kode atau nama
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
        }

        // Filter status
        if ($request->filled('status') && $request->status !== 'Semua status') {
            $query->where('status', $request->status);
        }

        $courses = $query->orderBy('created_at', 'desc')->get();

        // Statistik
        $totalKursus = Course::count();
        $kursusOpen = Course::where('status', 'Open')->count();

        return view('admin.courses.index', compact('courses', 'totalKursus', 'kursusOpen'));
    }

    /**
     * Tampilkan form tambah kursus
     */
    public function create()
    {
        return view('admin.courses.create');
    }

    /**
     * Simpan kursus baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'required|string|max:50',
            'name'        => 'required|string|max:255',
            'biaya'       => 'nullable|numeric|min:0',
            'kuota'       => 'nullable|integer|min:1',
            'mulai'       => 'nullable|date',
            'status'      => 'required|in:Open,Draft',
            'description' => 'nullable|string',
        ], [
            'code.required'    => 'Kode kursus wajib diisi.',
            'name.required'    => 'Nama kursus wajib diisi.',
            'status.required'  => 'Status wajib dipilih.',
            'status.in'        => 'Status harus Open atau Draft.',
        ]);

        Course::create($validated);

        return redirect()->route('admin.courses.index')
            ->with('success', '✅ Kursus berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail kursus
     */
    public function show(Course $course)
    {
        $course->load('participants');
        return view('admin.courses.show', compact('course'));
    }

    /**
     * Tampilkan form edit kursus
     */
    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * Update kursus
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'code'        => 'required|string|max:50',
            'name'        => 'required|string|max:255',
            'biaya'       => 'nullable|numeric|min:0',
            'kuota'       => 'nullable|integer|min:1',
            'mulai'       => 'nullable|date',
            'status'      => 'required|in:Open,Draft',
            'description' => 'nullable|string',
        ], [
            'code.required'    => 'Kode kursus wajib diisi.',
            'name.required'    => 'Nama kursus wajib diisi.',
            'status.required'  => 'Status wajib dipilih.',
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses.index')
            ->with('success', '✅ Kursus berhasil diupdate!');
    }

    /**
     * Hapus kursus
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', '🗑️ Kursus berhasil dihapus!');
    }

    // ============================================
    // CRUD PESERTA
    // ============================================

    /**
     * Tampilkan daftar peserta
     */
    public function participants()
    {
        $participants = Participant::with('course')->orderBy('created_at', 'desc')->get();
        return view('admin.participants.index', compact('participants'));
    }

    /**
     * Tampilkan form tambah peserta
     */
    public function createParticipant()
    {
        $courses = Course::all();
        return view('admin.participants.create', compact('courses'));
    }

    /**
     * Simpan peserta baru
     */
    public function storeParticipant(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:participants,email',
            'phone'     => 'nullable|string|max:20',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'course_id.required' => 'Kursus wajib dipilih.',
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'photo.mimes'        => 'Foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 2MB.',
        ]);

        $photoPath = '';
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('participant_photos', 'public');
        }

        Participant::create([
            'course_id'  => $validated['course_id'],
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('admin.participants.index')
            ->with('success', '✅ Peserta berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail peserta
     */
    public function showParticipant(Participant $participant)
    {
        $participant->load('course');
        return view('admin.participants.show', compact('participant'));
    }

    /**
     * Tampilkan form edit peserta
     */
    public function editParticipant(Participant $participant)
    {
        $courses = Course::all();
        return view('admin.participants.edit', compact('participant', 'courses'));
    }

    /**
     * Update peserta
     */
    public function updateParticipant(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:participants,email,' . $participant->id,
            'phone'     => 'nullable|string|max:20',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($participant->photo_path) {
                Storage::disk('public')->delete($participant->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('participant_photos', 'public');
        }

        $participant->update($validated);

        return redirect()->route('admin.participants.index')
            ->with('success', '✅ Peserta berhasil diupdate!');
    }

    /**
     * Hapus peserta
     */
    public function destroyParticipant(Participant $participant)
    {
        if ($participant->photo_path) {
            Storage::disk('public')->delete($participant->photo_path);
        }
        $participant->delete();

        return redirect()->route('admin.participants.index')
            ->with('success', '🗑️ Peserta berhasil dihapus!');
    }
}