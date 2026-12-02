@extends('layouts.app')

@section('title', 'Profile Saya')

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5>Identitas & Kontak</h5>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PUT')
                    
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                    </div>
                    
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                    </div>
                    
                    <div class="mb-3">
                        <label>Nomor HP</label>
                        <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                    </div>
                    
                    <div class="mb-3">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" value="{{ $user->jabatan }}">
                    </div>
                    
                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control">{{ $user->alamat }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label>Bio</label>
                        <textarea name="bio" class="form-control">{{ $user->bio }}</textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-teal">Simpan Profil</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-body">
                <h6>Informasi Akses</h6>
                <p><strong>Role:</strong> {{ $user->role }}</p>
                <p><strong>Status:</strong> {{ $user->status ?? 'aktif' }}</p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h6>Ganti Password</h6>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf @method('PUT')
                    
                    <div class="mb-3">
                        <label>Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label>Password Baru</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn btn-teal">Ganti Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection