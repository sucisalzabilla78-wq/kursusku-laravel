@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('styles')
<style>
    .card-form {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        max-width: 600px;
        margin: 0 auto;
        overflow: hidden;
    }
    .form-header {
        background-color: #137c6e;
        color: white;
        padding: 15px 20px;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
    }
    .btn-daftar {
        background-color: #137c6e;
        color: white;
        border: none;
        padding: 12px;
        font-size: 16px;
        font-weight: bold;
        width: 100%;
        border-radius: 6px;
    }
    .btn-daftar:hover {
        background-color: #0d5c52;
        color: white;
    }
    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }
    .form-text {
        font-size: 11px;
        color: #6c757d;
    }
</style>
@endsection

@section('content')

<div class="container mt-4 mb-5">
    <div class="card card-form">
        <div class="form-header">
            Form Pendaftaran Kursus
        </div>
        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('visitor.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- 1. Pilih Kursus --}}
                <div class="mb-3">
                    <label class="form-label">Pilih Kursus</label>
                    <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                        <option value="">-- Pilih Kursus --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 2. Nama Lengkap & Email --}}
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               placeholder="Masukkan nama lengkap" value="{{ old('name') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               placeholder="Masukkan email" value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- 3. No. HP & Foto --}}
                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                               placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Foto participant (Opsional)</label>
                        <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" 
                               accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Format: JPG, PNG, WEBP. Maks 2MB.</div>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- 4. Tombol Daftar --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-daftar">Daftar Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection