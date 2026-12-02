<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Operator Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand">👷 Operator Panel - {{ auth()->user()->name }}</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>
<div class="container mt-4">
    <h2>Dashboard Operator</h2>
    <p>Selamat datang, {{ auth()->user()->name }}. Anda memiliki akses <strong>Read Only</strong>.</p>
    <div class="card"><div class="card-body">
        <a href="{{ route('operator.participants') }}" class="btn btn-info">📋 Lihat Data Participant</a>
    </div></div>
</div>
</body>
</html>