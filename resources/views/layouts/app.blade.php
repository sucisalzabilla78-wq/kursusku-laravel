<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - KursusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-teal: #137c6e;
            --dark-teal: #0d5c52;
        }
        body { background-color: #f8f9fa; }
        
        /* NAVBAR ATAS */
        .navbar-kursusku {
            background-color: var(--primary-teal);
            padding: 15px 0;
        }
        .navbar-kursusku .navbar-brand {
            color: white !important;
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            display: block;
        }
        .navbar-kursusku .tagline {
            color: rgba(255,255,255,0.8);
            font-size: 12px;
            text-align: center;
            display: block;
        }
        
        /* MENU NAVBAR */
        .navbar-menu {
            background-color: var(--dark-teal);
            padding: 8px 0;
        }
        .navbar-menu .nav-link {
            color: white !important;
            font-size: 13px;
            padding: 5px 10px !important;
            white-space: nowrap;
        }
        .navbar-menu .nav-link:hover {
            color: #ffd700 !important;
        }
        .navbar-menu .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            border-radius: 4px;
        }
        
        /* BADGE ROLE */
        .badge-admin {
            background-color: #0d6efd;
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
        }
        .badge-operator {
            background-color: #6c757d;
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
        }
        
        /* TOMBOL */
        .btn-teal {
            background-color: var(--primary-teal);
            color: white;
            border: none;
        }
        .btn-teal:hover {
            background-color: var(--dark-teal);
            color: white;
        }
        .btn-hapus {
            color: #dc3545;
            border: 1px solid #dc3545;
            background: white;
            padding: 2px 10px;
            font-size: 12px;
        }
        .btn-hapus:hover {
            background-color: #dc3545;
            color: white;
        }
    </style>
    @yield('styles')
</head>
<body>

{{-- NAVBAR ATAS: LOGO KURSUSKU --}}
<nav class="navbar-kursusku">
    <div class="container">
        <div class="w-100 text-center">
            <a class="navbar-brand" href="#">KursusKu</a>
            <span class="tagline">Belajar Teknologi, Bangun Masa Depan</span>
        </div>
    </div>
</nav>

{{-- MENU NAVBAR --}}
<nav class="navbar-menu">
    <div class="container">
        <ul class="nav justify-content-center flex-wrap">
            <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Keunggulan</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Katalog</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Cara Daftar</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Media</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.courses.index') }}">Data Kursus</a></li>
            
            {{-- 👇 INI YANG DIUPDATE: Data Peserta --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.participants.index') }}">Data Peserta</a>
            </li>
            {{-- 👆 END UPDATE --}}
            
            <li class="nav-item"><a class="nav-link" href="#">Data Pendaftaran</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('visitor.register') }}">Daftar Kursus (Publik)</a></li>
            
            {{-- DROPDOWN USER --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    {{ auth()->user()->name }} ▾
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('profile.index') }}">👤 Profile Saya</a></li>
                    @if(auth()->user()->role === 'admin')
                        <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Kelola Akun</a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item" type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

{{-- KONTEN HALAMAN --}}
<div class="container mt-4 mb-5">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>