<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">👑 Admin Panel</a>
    </div>
</nav>
<div class="container mt-4">
    <h2>Edit Course</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.courses.update', $course->id) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Course</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $course->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control">{{ old('description', $course->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
</div>
</body>
</html>