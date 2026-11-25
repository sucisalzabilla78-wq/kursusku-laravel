<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Staff - Academic Monitor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f0f4f4; min-height: 100vh; }
        .navbar {
            background: linear-gradient(135deg, #0a3d3d 0%, #0d5c5c 50%, #117a7a 100%);
            color: white; padding: 15px 40px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 10px rgba(13, 92, 92, 0.3);
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 700; }
        .navbar-brand span { color: #5eead4; }
        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover, .nav-links a.active { color: #5eead4; }
        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; background: #5eead4; color: #0a3d3d; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; }
        .user-name { font-size: 14px; font-weight: 500; }
        .btn-logout { background: rgba(255,255,255,0.15); color: white; border: 1px solid rgba(255,255,255,0.3); padding: 7px 14px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 13px; }
        .btn-logout:hover { background: rgba(255,255,255,0.25); }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 30px; }
        .page-header { margin-bottom: 25px; }
        .page-header .label { display: inline-block; background: #e6f7f5; color: #0d5c5c; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; letter-spacing: 1px; margin-bottom: 10px; }
        .page-header h1 { font-size: 28px; font-weight: 700; color: #1a1a1a; }
        .page-header h1 span { color: #0d5c5c; }
        .page-header p { color: #666; font-size: 14px; margin-top: 5px; }
        .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .stats-row { display: flex; gap: 12px; margin-bottom: 20px; }
        .stat-mini { flex: 1; background: #e6f7f5; padding: 14px; border-radius: 10px; text-align: center; }
        .stat-mini .number { font-size: 24px; font-weight: 800; color: #0d5c5c; }
        .stat-mini .label { font-size: 11px; color: #666; margin-top: 3px; }
        .grid-layout { display: grid; grid-template-columns: 1fr 1.5fr; gap: 20px; }
        .card { background: white; border-radius: 14px; padding: 24px; border: 1px solid #e0e8e8; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0; }
        .card-header h3 { font-size: 16px; font-weight: 700; color: #1a1a1a; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px; }
        .form-group input, .form-group select { width: 100%; padding: 11px 14px; border: 1.5px solid #e0e8e8; border-radius: 10px; font-size: 14px; outline: none; background: #fafafa; }
        .form-group input:focus, .form-group select:focus { border-color: #0d5c5c; background: white; }
        .btn-submit { width: 100%; background: #0d5c5c; color: white; border: none; padding: 13px; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; margin-top: 5px; }
        .btn-submit:hover { background: #0a4a4a; }
        .staff-item { display: flex; align-items: center; gap: 14px; padding: 14px; border-radius: 10px; margin-bottom: 10px; background: #f8fafb; }
        .staff-item:hover { background: #e6f7f5; transform: translateX(3px); }
        .staff-avatar { width: 42px; height: 42px; border-radius: 50%; background: #0d5c5c; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; flex-shrink: 0; }
        .staff-content { flex: 1; }
        .staff-content strong { font-size: 14px; color: #1a1a1a; display: block; }
        .staff-content p { font-size: 12px; color: #666; margin-top: 2px; }
        .role-badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; }
        .role-admin { background: #dbeafe; color: #1e40af; }
        .role-dosen { background: #d1fae5; color: #065f46; }
        .btn-delete { background: #fee2e2; color: #dc2626; border: none; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-delete:hover { background: #fecaca; }
        .footer { text-align: center; padding: 30px; color: #999; font-size: 12px; margin-top: 40px; }
        @media (max-width: 768px) { .grid-layout { grid-template-columns: 1fr; } .nav-links { display: none; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand"><span>📚</span> Academic Monitor</div>
        <div class="nav-links">
            <a href="/dashboard">Beranda</a>
            <a href="/courses">Course</a>
            <a href="/enrollments">Enrollment</a>
            <a href="/staff" class="active">Akun Staff</a>
        </div>
        <div class="user-info">
            <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div class="user-name">{{ $user->name }}</div>
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <span class="label">STAFF MANAGEMENT</span>
            <h1>Kelola <span>Akun Staff</span></h1>
            <p>Tambah dan kelola akun Administrator & Dosen.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif

        <div class="stats-row">
            <div class="stat-mini">
                <div class="number">{{ $staffs->where('role', 'admin')->count() }}</div>
                <div class="label">Administrator</div>
            </div>
            <div class="stat-mini">
                <div class="number">{{ $staffs->where('role', 'dosen')->count() }}</div>
                <div class="label">Dosen</div>
            </div>
            <div class="stat-mini">
                <div class="number">{{ $staffs->count() }}</div>
                <div class="label">Total Staff</div>
            </div>
        </div>

        <div class="grid-layout">
            <div class="card">
                <div class="card-header"><h3>➕ Tambah Staff Baru</h3></div>
                <form method="POST" action="/staff">
                    @csrf
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Masukkan nama" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Masukkan email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Administrator</option>
                            <option value="dosen">Dosen</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">+ Tambah Staff</button>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>👥 Daftar Staff</h3>
                    <span style="background: #e6f7f5; color: #0d5c5c; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;">{{ $staffs->count() }} Staff</span>
                </div>

                @forelse($staffs as $staff)
                <div class="staff-item">
                    <div class="staff-avatar">{{ strtoupper(substr($staff->name, 0, 1)) }}</div>
                    <div class="staff-content">
                        <strong>{{ $staff->name }}</strong>
                        <p>{{ $staff->email }} • @{{ $staff->username }}</p>
                    </div>
                    <span class="role-badge role-{{ $staff->role }}">{{ ucfirst($staff->role) }}</span>
                    @if($staff->id !== $user->id)
                    <form method="POST" action="/staff/{{ $staff->id }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">🗑️</button>
                    </form>
                    @endif
                </div>
                @empty
                <div style="text-align: center; padding: 40px; color: #666;">
                    <p style="font-size: 48px; margin-bottom: 10px;">👥</p>
                    <p>Belum ada staff terdaftar.</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="footer">© 2026 Academic Monitor — KursusKu Laravel</div>
    </div>
</body>
</html>