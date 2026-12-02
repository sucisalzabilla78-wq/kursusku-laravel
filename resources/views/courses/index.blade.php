<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Kursus - KursusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .header-banner {
            background-color: #0b6e4f;
            color: #ffffff;
        }
        .nav-custom {
            background-color: #095c42;
        }
        .nav-custom .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
        }
        .nav-custom .nav-link:hover,
        .nav-custom .nav-link.active {
            color: #ffffff;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- Header & Navbar -->
    <header class="header-banner pt-3">
        <div class="container text-center pb-2">
            <h4 class="fw-bold mb-0">KursusKu</h4>
            <small class="text-white-50">Belajar Teknologi, Bangun Masa Depan</small>
        </div>
        <nav class="navbar navbar-expand-lg nav-custom">
            <div class="container">
                <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-center" id="mainNav">
                    <ul class="navbar-nav align-items-center">
                        <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Keunggulan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Katalog</a></li>
                        <li class="nav-link disabled text-white-50">|</li>
                        <li class="nav-item"><a class="nav-link active" href="{{ route('kursus.index') }}">Data Kursus</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Data Peserta</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Data Pendaftaran</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                Admin
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">Profil Admin</a></li>
                                <li><a class="dropdown-item" href="#">Kelola Akun</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="container my-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Judul & Tombol Tambah -->
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h4 class="fw-semibold mb-1">Kelola Data Kursus</h4>
                <p class="text-muted small mb-0">Data diambil dari MySQL melalui Eloquent.</p>
            </div>
            <a href="{{ route('kursus.create') }}" class="btn btn-success btn-sm px-3 py-2">
                + Tambah Kursus
            </a>
        </div>

        <!-- Kartu Statistik -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="bg-primary text-white rounded p-3 shadow-sm">
                    <div class="small fw-semibold">Total Kursus: {{ $totalKursus }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bg-success text-white rounded p-3 shadow-sm">
                    <div class="small fw-semibold">Kursus Open: {{ $kursusOpen }}</div>
                </div>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form action="{{ route('kursus.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control form-control-sm"
                            placeholder="Cari kode atau nama kursus..."
                        >
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>Semua status</option>
                            <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-teal btn-sm w-100 text-white" style="background-color: #0e8a7d;">
                            Cari
                        </button>
                    </div>
                    <div class="col-md-1">
                        <a href="{{ route('kursus.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Data Kursus -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode</th>
                                <th>Nama</th>
                                <th>Biaya</th>
                                <th>Kuota</th>
                                <th>Mulai</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kursuses as $kursus)
                                <tr>
                                    <td class="ps-3 fw-medium">{{ $kursus->kode }}</td>
                                    <td>{{ $kursus->nama }}</td>
                                    <td>Rp {{ number_format($kursus->biaya, 0, ',', '.') }}</td>
                                    <td>{{ $kursus->kuota }}</td>
                                    <td>{{ $kursus->tanggal_mulai->format('d/m/Y') }}</td>
                                    <td>
                                        @if($kursus->status === 'open')
                                            <span class="badge bg-success">Open</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($kursus->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('kursus.show', $kursus->id) }}" class="btn btn-outline-info btn-sm py-0 px-2">Detail</a>
                                        <a href="{{ route('kursus.edit', $kursus->id) }}" class="btn btn-outline-warning btn-sm py-0 px-2">Edit</a>
                                        <form action="{{ route('kursus.destroy', $kursus->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Data kursus tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>