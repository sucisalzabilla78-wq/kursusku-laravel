@extends('layouts.app')

@section('title', 'Detail Peserta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Detail Peserta</h4>
    <a href="{{ route('admin.participants.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-3 text-center">
                @if($participant->photo_path)
                    <img src="{{ asset('storage/'.$participant->photo_path) }}" class="rounded-circle mb-3" style="width:150px;height:150px;object-fit:cover;">
                @else
                    <div style="width:150px;height:150px;border-radius:50%;background:#e9ecef;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;">
                        <span style="font-size:60px;color:#6c757d;">{{ strtoupper(substr($participant->name, 0, 1)) }}</span>
                    </div>
                @endif
            </div>
            <div class="col-md-9">
                <table class="table table-borderless">
                    <tr><th style="width:150px;">Nama</th><td>: {{ $participant->name }}</td></tr>
                    <tr><th>Email</th><td>: {{ $participant->email }}</td></tr>
                    <tr><th>No. HP</th><td>: {{ $participant->phone ?? '-' }}</td></tr>
                    <tr><th>Kursus</th><td>: {{ $participant->course->name }}</td></tr>
                    <tr><th>Tanggal Daftar</th><td>: {{ $participant->created_at->format('d/m/Y H:i') }}</td></tr>
                </table>
                <div class="mt-3">
                    <a href="{{ route('admin.participants.edit', $participant->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.participants.destroy', $participant->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection