@extends('layouts.app')

@section('title', 'Profile Saya')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Identitas & Kontak</h5>
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Lengkap *</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email Login *</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nomor HP</label>
                                <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jabatan</label>
                                <input type="text" name="jabatan" class="form-control" value="{{ $user->jabatan }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2">{{ $user->alamat }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Bio Singkat</label>
                                <textarea name="bio" class="form-control" rows="2">{{ $user->bio }}</textarea>
                            </div>
                        </div>
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-teal">Simpan Profil</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-2">Account Access</div>
                    <h5 class="fw-bold mb-3">Informasi akses</h5>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Role</label>
                        <div><span class="badge bg-dark">{{ ucfirst($user->role) }}</span></div>
                    </div>
                    <div>
                        <label class="form-label fw-bold">Status</label>
                        <div><span class="badge bg-success">Aktif</span></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-2">Security</div>
                    <h5 class="fw-bold mb-2">Ganti Password</h5>
                    <p class="text-muted small">Password baru minimal 8 karakter serta mengandung huruf besar, kecil, angka, dan simbol.</p>
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="new_password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" class="form-control">
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-teal">Ganti Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection