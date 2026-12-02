@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Data Peserta (Read Only)</h4>
    <a href="{{ route('operator.dashboard') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
            @forelse($participants as $p)
                <tr>
                    <td>{{ $p->course->name }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->phone ?? '-' }}</td>
                    <td>
                        @if($p->photo_path)
                            <img src="{{ asset('storage/'.$p->photo_path) }}" width="50" style="border-radius:50%;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4">Belum ada peserta</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection