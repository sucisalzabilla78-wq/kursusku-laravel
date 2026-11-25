<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Management - Academic Monitor</title>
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
        .container { max-width: 900px; margin: 30px auto; padding: 0 30px; }
        .page-header { margin-bottom: 25px; }
        .page-header .label { display: inline-block; background: #e6f7f5; color: #0d5c5c; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; letter-spacing: 1px; margin-bottom: 10px; }
        .page-header h1 { font-size: 28px; font-weight: 700; color: #1a1a1a; }
        .page-header h1 span { color: #0d5c5c; }
        .page-header p { color: #666; font-size: 14px; margin-top: 5px; }
        .header-actions { display: flex; justify-content: flex-end; margin-bottom: 20px; }
        .btn-add { background: #0d5c5c; color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-add:hover { background: #0a4a4a; transform: translateY(-2px); }
        .search-bar { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-input { flex: 1; padding: 12px 16px; border: 1.5px solid #e0e8e8; border-radius: 10px; font-size: 14px; outline: none; background: white; }
        .search-input:focus { border-color: #0d5c5c; }
        .search-btn { background: #0d5c5c; color: white; border: none; padding: 12px 20px; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .search-btn:hover { background: #0a4a4a; }
        .enrollment-list { display: flex; flex-direction: column; gap: 12px; }
        .enrollment-item { background: white; border-radius: 12px; padding: 18px 22px; border: 1px solid #e0e8e8; display: flex; align-items: center; gap: 16px; transition: all 0.2s; }
        .enrollment-item:hover { border-color: #0d5c5c; box-shadow: 0 4px 15px rgba(13, 92, 92, 0.08); transform: translateX(3px); }
        .enrollment-icon { width: 42px; height: 42px; border-radius: 10px; background: #e6f7f5; color: #0d5c5c; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .enrollment-content { flex: 1; }
        .enrollment-content strong { font-size: 15px; color: #1a1a1a; display: block; margin-bottom: 3px; }
        .enrollment-content p { font-size: 12px; color: #666; }
        .enrollment-actions { display: flex; align-items: center; gap: 10px; }
        .status-badge { background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; }
        .btn-detail { color: #0d5c5c; text-decoration: none; font-size: 13px; font-weight: 600; }
        .btn-detail:hover { color: #0a3d3d; }
        .footer { text-align: center; padding: 30px; color: #999; font-size: 12px; margin-top: 40px; }
        @media (max-width: 700px) { .nav-links { display: none; } .enrollment-item { flex-direction: column; align-items: flex-start; } .enrollment-actions { margin-top: 10px; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand"><span>📚</span> Academic Monitor</div>
        <div class="nav-links">
            <a href="/dashboard">Beranda</a>
            <a href="/courses">Course</a>
            <a href="/enrollments" class="active">Enrollment</a>
            <a href="/staff">Akun Staff</a>
        </div>
        <div class="user-info">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-name">{{ auth()->user()->name }}</div>
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <span class="label">ENROLLMENT MANAGEMENT</span>
            <h1>Daftar <span>Enrollment</span></h1>
            <p>Kelola pendaftaran peserta ke course.</p>
        </div>

        <div class="header-actions">
            <a href="/enrollments/create" class="btn-add">+ Tambah Enrollment</a>
        </div>

        <div class="search-bar">
            <input type="text" class="search-input" placeholder="Cari enrollment..." id="searchInput">
            <button class="search-btn">🔍 Cari</button>
        </div>

        <div class="enrollment-list" id="enrollmentList">
            @forelse($enrollments ?? [] as $enrollment)
            <div class="enrollment-item">
                <div class="enrollment-icon">📋</div>
                <div class="enrollment-content">
                    <strong>{{ $enrollment->course->name ?? 'Course ' . $loop->iteration }}</strong>
                    <p>{{ $enrollment->user->name ?? 'Mahasiswa' }} enrolled pada {{ $enrollment->created_at->format('d M Y') }}</p>
                </div>
                <div class="enrollment-actions">
                    <span class="status-badge">Aktif</span>
                    <a href="/enrollments/{{ $enrollment->id }}" class="btn-detail">Detail →</a>
                </div>
            </div>
            @empty
            <div class="enrollment-item">
                <div class="enrollment-icon">📋</div>
                <div class="enrollment-content">
                    <strong>Course 1</strong>
                    <p>Mahasiswa 1 enrolled pada 23 Nov 2026</p>
                </div>
                <div class="enrollment-actions">
                    <span class="status-badge">Aktif</span>
                    <a href="#" class="btn-detail">Detail →</a>
                </div>
            </div>
            <div class="enrollment-item">
                <div class="enrollment-icon">📋</div>
                <div class="enrollment-content">
                    <strong>Course 2</strong>
                    <p>Mahasiswa 2 enrolled pada 23 Nov 2026</p>
                </div>
                <div class="enrollment-actions">
                    <span class="status-badge">Aktif</span>
                    <a href="#" class="btn-detail">Detail →</a>
                </div>
            </div>
            <div class="enrollment-item">
                <div class="enrollment-icon">📋</div>
                <div class="enrollment-content">
                    <strong>Course 3</strong>
                    <p>Mahasiswa 3 enrolled pada 16 Nov 2026</p>
                </div>
                <div class="enrollment-actions">
                    <span class="status-badge">Aktif</span>
                    <a href="#" class="btn-detail">Detail →</a>
                </div>
            </div>
            <div class="enrollment-item">
                <div class="enrollment-icon">📋</div>
                <div class="enrollment-content">
                    <strong>Course 4</strong>
                    <p>Mahasiswa 4 enrolled pada 09 Nov 2026</p>
                </div>
                <div class="enrollment-actions">
                    <span class="status-badge">Aktif</span>
                    <a href="#" class="btn-detail">Detail →</a>
                </div>
            </div>
            @endforelse
        </div>

        <div class="footer">© 2026 Academic Monitor — KursusKu Laravel</div>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const items = document.querySelectorAll('.enrollment-item');
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(query) ? 'flex' : 'none';
            });
        });
    </script>
</body>
</html>