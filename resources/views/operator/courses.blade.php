@extends('layouts.app')

@section('title', 'Data Kursus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Data Kursus (Read Only)</h4>
    <a href="{{ route('operator.dashboard') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Course</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center py-4">Belum ada course</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection