@extends('layouts.app')

@section('title', 'Operator Dashboard')

@section('content')
<div class="text-center mb-4">
    <h4>Dashboard Operator</h4>
    <p class="text-muted">Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Anda memiliki akses <strong>Read Only</strong>.</p>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <h2 style="color:#137c6e;">👥</h2>
                <h5>Data Peserta</h5>
                <p class="text-muted small">Lihat daftar participant yang mendaftar</p>
                <a href="{{ route('operator.participants') }}" class="btn btn-teal">Buka</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <h2 style="color:#6c757d;">📋</h2>
                <h5>Data Kursus</h5>
                <p class="text-muted small">Lihat daftar course yang tersedia</p>
                <a href="{{ route('operator.courses') }}" class="btn btn-teal">Buka</a>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-warning mt-4">
    <strong>⚠️ Catatan:</strong> Operator <strong>tidak dapat</strong> menambah, menghapus, atau mengubah data akun & course.
</div>
@endsection