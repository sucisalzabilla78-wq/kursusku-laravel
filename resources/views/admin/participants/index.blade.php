@extends('layouts.app')

@section('title', 'Data Peserta Kursus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Data Peserta Kursus</h4>
    <a href="{{ route('admin.participants.create') }}" class="btn btn-teal">+ Tambah Peserta</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($participants as $p)
                    <tr>
                        <td>
                            @if($p->photo_path)
                                <img src="{{ asset('storage/'.$p->photo_path) }}" 
                                     width="40" height="40" 
                                     style="border-radius:50%; object-fit:cover;">
                            @else
                                <div style="width:40px;height:40px;border-radius:50%;background:#e9ecef;display:inline-flex;align-items:center;justify-content:center;">
                                    <small>{{ strtoupper(substr($p->name, 0, 1)) }}</small>
                                </div>
                            @endif
                        </td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->phone ?? '-' }}</td>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.participants.show', $p->id) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                            <a href="{{ route('admin.participants.edit', $p->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.participants.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin hapus peserta ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada peserta</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection