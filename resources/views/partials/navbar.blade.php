<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Academic Monitor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f0f4f4; min-height: 100vh; }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #0a3d3d 0%, #0d5c5c 50%, #117a7a 100%);
            color: white; padding: 15px 40px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 10px rgba(13, 92, 92, 0.3);
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 700; }
        .navbar-brand span { color: #5eead4; }
        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a {
            color: rgba(255,255,255,0.85); text-decoration: none; font-size: 14px;
            font-weight: 500; transition: color 0.2s;
        }
        .nav-links a:hover, .nav-links a.active { color: #5eead4; }
        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: #5eead4; color: #0a3d3d;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }
        .user-name { font-size: 14px; font-weight: 500; }
        .user-role {
            background: rgba(94, 234, 212, 0.2); color: #5eead4;
            padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;
        }
        .btn-logout {
            background: rgba(255,255,255,0.15); color: white; border: 1px solid rgba(255,255,255,0.3);
            padding: 7px 14px; border-radius: 8px; font-weight: 600; cursor: pointer;
            font-size: 13px; transition: all 0.2s;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.25); }

        /* CONTAINER */
        .container { max-width: 1200px; margin: 30px auto; padding: 0 30px; }

        /* HEADER */
        .page-header { margin-bottom: 30px; }
        .page-header .label {
            display: inline-block; background: #e6f7f5; color: #0d5c5c;
            padding: 5px 12px; border-radius: 20px; font-size: 11px;
            font-weight: 600; letter-spacing: 1px; margin-bottom: 10px;
        }
        .page-header h1 { font-size: 28px; font-weight: 700; color: #1a1a1a; }
        .page-header h1 span { color: #0d5c5c; }
        .page-header p { color: #666; font-size: 14px; margin-top: 5px; }

        /* ALERT */
        .alert {
            padding: 14px 18px; border-radius: 10px; margin-bottom: 25px;
            font-size: 14px; display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* STATS CARDS */
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 20px; margin-bottom: 30px;
        }
        .stat-card {
            background: white; padding: 24px; border-radius: 14px;
            border: 1px solid #e0e8e8; transition: all 0.3s;
            position: relative; overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(13, 92, 92, 0.12);
            border-color: #0d5c5c;
        }
        .stat-card::before {
            content: ''; position: absolute; top: 0; left: 0;
            width: 4px; height: 100%; background: #0d5c5c;
        }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 10px;
            background: #e6f7f5; color: #0d5c5c;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 15px;
        }
        .stat-value { font-size: 32px; font-weight: 800; color: #0d5c5c; }
        .stat-label { font-size: 13px; color: #666; margin-top: 5px; font-weight: 500; }

        /* CONTENT CARDS */
        .content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
        .card {
            background: white; border-radius: 14px; padding: 24px;
            border: 1px solid #e0e8e8;
        }
        .card-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0;
        }
        .card-header h3 { font-size: 16px; font-weight: 700; color: #1a1a1a; }
        .card-header .badge {
            background: #e6f7f5; color: #0d5c5c; padding: 4px 10px;
            border-radius: 12px; font-size: 11px; font-weight: 600;
        }

        /* ACTIVITY LIST */
        .activity-item {
            display: flex; align-items: center; gap: 14px;
            padding: 14px; border-radius: 10px; margin-bottom: 10px;
            background: #f8fafb; transition: background 0.2s;
        }
        .activity-item:hover { background: #e6f7f5; }
        .activity-icon {
            width: 38px; height: 38px; border-radius: 50%;
            background: #0d5c5c; color: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .activity-content { flex: 1; }
        .activity-content strong { font-size: 14px; color: #1a1a1a; display: block; }
        .activity-content p { font-size: 12px; color: #666; margin-top: 3px; }

        /* QUICK ACTIONS */
        .action-btn {
            display: flex; align-items: center; gap: 12px;
            padding: 14px; border-radius: 10px; margin-bottom: 10px;
            background: #f8fafb; border: 1px solid #e0e8e8;
            cursor: pointer; transition: all 0.2s; text-decoration: none; color: inherit;
        }
        .action-btn:hover {
            background: #e6f7f5; border-color: #0d5c5c;
            transform: translateX(3px);
        }
        .action-btn .icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: #0d5c5c; color: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .action-btn strong { font-size: 14px; display: block; color: #1a1a1a; }
        .action-btn p { font-size: 12px; color: #666; margin-top: 2px; }
        .action-btn .arrow { margin-left: auto; color: #0d5c5c; font-weight: 700; }

        /* FOOTER */
        .footer {
            text-align: center; padding: 30px; color: #999;
            font-size: 12px; margin-top: 40px;
        }

        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .content-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">
            <span>📚</span> Academic Monitor
        </div>
        <div class="nav-links">
            <a href="/dashboard" class="active">Beranda</a>
            <a href="/courses">Course</a>
            <a href="/enrollments">Enrollment</a>
            <a href="#">Akun Staff</a>
        </div>
        <div class="user-info">
            <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ $user->name }}</div>
                <span class="user-role">{{ ucfirst($user->role) }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <!-- CONTAINER -->
    <div class="container">
        <!-- ALERT -->
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif

        <!-- PAGE HEADER -->
        <div class="page-header">
            <span class="label">DASHBOARD</span>
            <h1>Selamat Datang, <span>{{ $user->name }}</span> 👋</h1>
            <p>Ringkasan aktivitas pembelajaran Anda hari ini.</p>
        </div>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-value">24</div>
                <div class="stat-label">Total Course</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-value">156</div>
                <div class="stat-label">Total Participant</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-value">89</div>
                <div class="stat-label">Enrollment Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-value">98%</div>
                <div class="stat-label">Tingkat Kehadiran</div>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content-grid">
            <!-- AKTIVITAS TERBARU -->
            <div class="card">
                <div class="card-header">
                    <h3>Aktivitas Terbaru</h3>
                    <span class="badge">Live</span>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">+</div>
                    <div class="activity-content">
                        <strong>Course baru "Pemrograman Web" ditambahkan</strong>
                        <p>2 jam yang lalu</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">👥</div>
                    <div class="activity-content">
                        <strong>15 mahasiswa baru enrolled ke course "Basis Data"</strong>
                        <p>5 jam yang lalu</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">📊</div>
                    <div class="activity-content">
                        <strong>Nilai UTS "Algoritma" telah dipublikasikan</strong>
                        <p>1 hari yang lalu</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">📅</div>
                    <div class="activity-content">
                        <strong>Jadwal kelas "Jaringan Komputer" diperbarui</strong>
                        <p>2 hari yang lalu</p>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="card">
                <div class="card-header">
                    <h3>Aksi Cepat</h3>
                </div>
                <a href="/courses/create" class="action-btn">
                    <div class="icon">+</div>
                    <div>
                        <strong>Tambah Course</strong>
                        <p>Buat kelas baru</p>
                    </div>
                    <span class="arrow">→</span>
                </a>
                <a href="/enrollments" class="action-btn">
                    <div class="icon">👥</div>
                    <div>
                        <strong>Kelola Enrollment</strong>
                        <p>Lihat daftar peserta</p>
                    </div>
                    <span class="arrow">→</span>
                </a>
                <a href="#" class="action-btn">
                    <div class="icon">📊</div>
                    <div>
                        <strong>Lihat Laporan</strong>
                        <p>Statistik pembelajaran</p>
                    </div>
                    <span class="arrow">→</span>
                </a>
                <a href="#" class="action-btn">
                    <div class="icon">⚙️</div>
                    <div>
                        <strong>Pengaturan</strong>
                        <p>Konfigurasi akun</p>
                    </div>
                    <span class="arrow">→</span>
                </a>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            © 2026 Academic Monitor — KursusKu Laravel
        </div>
    </div>
</body>
</html>