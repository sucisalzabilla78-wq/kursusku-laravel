<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Course;

class OperatorController extends Controller
{
    /**
     * Dashboard Operator
     */
    public function index()
    {
        return view('operator.dashboard');
    }

    /**
     * Lihat Data Peserta (Read Only)
     */
    public function participants()
    {
        $participants = Participant::with('course')->get();
        return view('operator.participants', compact('participants'));
    }

    /**
     * Lihat Data Kursus (Read Only)
     */
    public function courses()
    {
        $courses = Course::all();
        return view('operator.courses', compact('courses'));
    }
}