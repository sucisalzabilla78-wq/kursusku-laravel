<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin & Dosen - Academic Monitor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { min-height: 100vh; background: #f5f5f5; }
        .container { display: flex; min-height: 100vh; }
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #0a3d3d 0%, #0d5c5c 50%, #117a7a 100%);
            color: white; padding: 40px 50px;
            display: flex; flex-direction: column; position: relative; overflow: hidden;
        }
        .left-panel::before {
            content: ''; position: absolute; top: -100px; right: -100px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            border-radius: 50%;
        }
        .logo { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 700; margin-bottom: 40px; }
        .workspace-label { display: flex; align-items: center; gap: 8px; font-size: 12px; letter-spacing: 2px; margin-bottom: 30px; color: rgba(255,255,255,0.8); }
        .dot { width: 8px; height: 8px; background: #4ade80; border-radius: 50%; }
        .left-panel h1 { font-size: 48px; font-weight: 800; line-height: 1.1; margin-bottom: 20px; }
        .highlight { color: #5eead4; }
        .left-panel > p { font-size: 14px; opacity: 0.85; line-height: 1.6; margin-bottom: 40px; max-width: 400px; }
        .preview-card {
            background: rgba(255,255,255,0.08); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.15); border-radius: 16px; padding: 20px; max-width: 320px;
        }
        .card-header { display: flex; justify-content: space-between; align-items: center; font-size: 11px; letter-spacing: 1px; margin-bottom: 15px; }
        .card-header button { background: white; color: #0a3d3d; border: none; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; cursor: pointer; }
        .card-item { display: flex; align-items: center; gap: 12px; padding: 12px; background: rgba(255,255,255,0.05); border-radius: 10px; margin-bottom: 8px; }
        .card-item .icon { font-size: 20px; }
        .card-item strong { font-size: 14px; display: block; }
        .card-item p { font-size: 11px; opacity: 0.7; }
        .footer-text { margin-top: auto; font-size: 12px; opacity: 0.6; text-align: right; }
        .right-panel { flex: 1; background: white; padding: 40px 60px; display: flex; flex-direction: column; position: relative; }
        .back-link { position: absolute; top: 40px; left: 60px; color: #666; text-decoration: none; font-size: 14px; }
        .portal-link { position: absolute; top: 40px; right: 60px; color: #0d5c5c; text-decoration: none; font-size: 14px; font-weight: 500; }
        .login-form { margin: auto 0; max-width: 420px; width: 100%; }
        .badge { display: inline-block; background: #e6f7f5; color: #0d5c5c; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 600; letter-spacing: 1px; margin-bottom: 20px; }
        .login-form h2 { font-size: 32px; font-weight: 700; color: #1a1a1a; margin-bottom: 10px; }
        .subtitle { color: #666; font-size: 14px; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; color: #333; }
        .input-wrapper { display: flex; align-items: center; border: 1.5px solid #e0e0e0; border-radius: 10px; padding: 12px 14px; background: #fafafa; transition: border 0.2s; }
        .input-wrapper:focus-within { border-color: #0d5c5c; background: white; }
        .input-icon { margin-right: 10px; opacity: 0.5; }
        .input-wrapper input { flex: 1; border: none; background: transparent; outline: none; font-size: 14px; }
        .toggle-pass { background: none; border: none; color: #0d5c5c; font-weight: 600; cursor: pointer; font-size: 13px; }
        .btn-login { width: 100%; background: #0d5c5c; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 10px; transition: background 0.2s; }
        .btn-login:hover { background: #0a4a4a; }
        .or-text { text-align: center; color: #999; font-size: 13px; margin: 20px 0; }
        .mahasiswa-login { display: flex; align-items: center; gap: 12px; padding: 16px; border: 1.5px solid #e0e0e0; border-radius: 10px; cursor: pointer; transition: all 0.2s; text-decoration: none; color: inherit; }
        .mahasiswa-login:hover { border-color: #0d5c5c; background: #f0fafa; }
        .mahasiswa-login .icon { font-size: 24px; }
        .mahasiswa-login strong { font-size: 14px; display: block; }
        .mahasiswa-login p { font-size: 12px; color: #666; }
        .mahasiswa-login span:last-child { margin-left: auto; color: #999; }
        .forgot-link { display: block; text-align: center; margin-top: 20px; color: #666; font-size: 13px; text-decoration: none; }
        .forgot-link:hover { color: #0d5c5c; }
        footer { text-align: center; font-size: 12px; color: #999; margin-top: 40px; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fee; color: #c00; border: 1px solid #fcc; }
        .alert-success { background: #efe; color: #060; border: 1px solid #cfc; }
        @media (max-width: 900px) { .container { flex-direction: column; } .left-panel { padding: 30px; } .left-panel h1 { font-size: 32px; } .right-panel { padding: 30px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="logo"><span>📚 Academic Monitor</span></div>
            <div class="workspace-label"><span class="dot"></span> WORKSPACE AKADEMIK</div>
            <h1>Setiap kelas.<br>Setiap progres.<br><span class="highlight">Lebih terarah.</span></h1>
            <p>Kelola presensi, tugas, nilai, dan perkembangan mahasiswa melalui dashboard yang terintegrasi.</p>
            <div class="preview-card">
                <div class="card-header"><span>📋 RINGKASAN KELAS</span><button>+ Aktif</button></div>
                <div class="card-item"><span class="icon">✅</span><div><strong>Presensi QR</strong><p>Aktif untuk presensi</p></div></div>
                <div class="card-item"><span class="icon">📄</span><div><strong>Nilai dan Tugas</strong><p>Menunggu nilai dari dosen</p></div></div>
            </div>
            <div class="footer-text">Academic Monitor</div>
        </div>
        <div class="right-panel">
            <a href="/" class="back-link">← Kembali ke Beranda</a>
            <a href="#" class="portal-link">Portal Mahasiswa ↗</a>
            <div class="login-form">
                <span class="badge">AKSES ADMINISTRATOR & DOSEN</span>
                <h2>Selamat datang 👋</h2>
                <p class="subtitle">Masuk ke dashboard Anda untuk mengelola aktivitas pembelajaran.</p>
                @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf
                    <div class="form-group">
                        <label>Username</label>
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" name="username" placeholder="Masukkan username" required value="{{ old('username') }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                            <button type="button" class="toggle-pass" onclick="togglePassword()">Lihat</button>
                        </div>
                    </div>
                    <button type="submit" class="btn-login">Masuk ke Dashboard →</button>
                </form>
                <p class="or-text">atau masuk sebagai</p>
                <a href="#" class="mahasiswa-login">
                    <span class="icon">🎓</span>
                    <div><strong>Mahasiswa</strong><p>Masuk sebagai mahasiswa untuk melihat progres & presensi</p></div>
                    <span>→</span>
                </a>
                <a href="#" class="forgot-link">🔑 Lupa atau tidak punya username dan password</a>
            </div>
            <footer>© 2026 Academic Monitor — KursusKu Laravel</footer>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passInput = document.getElementById('password');
            const btn = document.querySelector('.toggle-pass');
            if (passInput.type === 'password') { passInput.type = 'text'; btn.textContent = 'Sembunyikan'; }
            else { passInput.type = 'password'; btn.textContent = 'Lihat'; }
        }
    </script>
</body>
</html>