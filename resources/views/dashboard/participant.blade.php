<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Participant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand">👷 Operator Panel</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>
<div class="container mt-4">
    <h2>Data Participant (Read Only)</h2>
    <table class="table table-striped">
        <thead>
            <tr><th>Course</th><th>Nama</th><th>Email</th><th>No HP</th><th>Foto</th></tr>
        </thead>
        <tbody>
        @forelse($participants as $p)
            <tr>
                <td>{{ $p->course->name }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->phone ?? '-' }}</td>
                <td><img src="{{ asset('storage/'.$p->photo_path) }}" width="50"></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Belum ada participant</td></tr>
        @endforelse
        </tbody>
    </table>
    <a href="{{ route('operator.dashboard') }}" class="btn btn-secondary">← Kembali</a>
</div>
</body>
</html>