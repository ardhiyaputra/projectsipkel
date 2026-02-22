<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SipKel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2167 0%, #1e40af 45%, #3b82f6 100%);
            display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .auth-wrap { width: 100%; max-width: 430px; }
        .auth-card {
            background: #fff; border-radius: 20px; padding: 40px 36px;
            box-shadow: 0 30px 70px rgba(0,0,0,.3);
        }
        /* ╔══════════════════════════════╗
           ║  LOGO AREA — LOGIN PAGE     ║
           ╚══════════════════════════════╝ */
        .logo-wrap {
            width: 82px; height: 82px; border-radius: 18px;
            background: linear-gradient(135deg, #0f2167, #3b82f6);
            margin: 0 auto 14px;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; box-shadow: 0 8px 24px rgba(59,130,246,.4);
        }
        .logo-wrap img { width: 100%; height: 100%; object-fit: contain; }
        .logo-wrap i    { font-size: 38px; color: #fff; }
        .app-title   { font-size: 26px; font-weight: 800; color: #1e3a8a; letter-spacing: -.5px; }
        .app-tagline { font-size: 13px; color: #64748b; margin-top: 3px; }
        .form-label  { font-weight: 600; font-size: 13px; color: #374151; margin-bottom: 5px; }
        .form-control {
            border-radius: 9px; border: 1.5px solid #e2e8f0;
            padding: 10px 14px; font-size: 14px; transition: border-color .2s;
        }
        .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.13); }
        .btn-primary-custom {
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            border: none; border-radius: 9px; padding: 11px;
            font-weight: 700; font-size: 15px; color: #fff; width: 100%;
            transition: all .2s; letter-spacing: .1px;
        }
        .btn-primary-custom:hover { transform: translateY(-1px); box-shadow: 0 8px 22px rgba(59,130,246,.4); }
        .divider { display: flex; align-items: center; gap: 12px; margin: 18px 0; color: #94a3b8; font-size: 12px; }
        .divider::before, .divider::after { content:''; flex:1; height:1px; background:#e2e8f0; }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="logo-wrap">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SipKel">
                @else
                    <i class="bi bi-mortarboard-fill"></i>
                @endif
            </div>
            <div class="app-title">SipKel</div>
            <div class="app-tagline">Sistem Piket Kelas Digital</div>
        </div>

        @if($errors->any())
            <div class="mb-3 p-3 rounded-3" style="background:#fef2f2;border-left:3px solid #ef4444;">
                <div style="font-size:13px;color:#991b1b;">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" placeholder="Masukkan email" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-primary-custom">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke SipKel
            </button>
        </form>

        <div class="divider">atau</div>
        <div class="text-center" style="font-size:14px;color:#64748b;">
            Belum punya akun?
            <a href="/register" style="color:#2563eb;font-weight:700;text-decoration:none;">Daftar Sekarang</a>
        </div>
    </div>
</div>
</body>
</html>