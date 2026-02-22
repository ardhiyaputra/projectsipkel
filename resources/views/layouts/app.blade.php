<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SipKel — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --primary-light: #dbeafe;
            --accent: #3b82f6;
            --sidebar-w: 265px;
        }
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { background: #f1f5f9; min-height: 100vh; margin: 0; }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: linear-gradient(180deg, #0f2167 0%, #1e40af 55%, #2563eb 100%);
            z-index: 1000; overflow-y: auto; overflow-x: hidden;
            box-shadow: 4px 0 24px rgba(15,33,103,.35);
            transition: transform .3s ease;
            display: flex; flex-direction: column;
        }
        .sidebar-logo {
            padding: 22px 18px 18px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .logo-box {
            background: rgba(255,255,255,.1);
            border: 2px dashed rgba(255,255,255,.3);
            border-radius: 14px;
            height: 72px;
            display: flex; align-items: center; justify-content: center;
            transition: all .2s; position: relative; overflow: hidden;
        }
        .logo-box img { max-height: 64px; max-width: calc(100% - 12px); object-fit: contain; }
        .logo-placeholder { color: rgba(255,255,255,.5); font-size: 12px; text-align: center; }
        .logo-placeholder i { font-size: 26px; display: block; margin-bottom: 3px; color: rgba(255,255,255,.7); }
        .app-name { color: #fff; font-size: 19px; font-weight: 800; margin-top: 10px; letter-spacing: -.3px; }
        .app-sub  { color: rgba(255,255,255,.5); font-size: 11px; margin-top: 1px; }

        .sidebar-nav { padding: 10px 0; flex: 1; }
        .nav-section { padding: 14px 20px 5px; color: rgba(255,255,255,.35); font-size: 10px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
        .sidebar-link {
            display: flex; align-items: center; gap: 11px;
            padding: 9px 14px; margin: 2px 10px; border-radius: 9px;
            color: rgba(255,255,255,.7); text-decoration: none;
            font-size: 13.5px; font-weight: 500; transition: all .18s;
        }
        .sidebar-link:hover { background: rgba(255,255,255,.12); color: #fff; }
        .sidebar-link.active { background: rgba(255,255,255,.18); color: #fff; font-weight: 700; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
        .sidebar-link i { width: 19px; text-align: center; font-size: 15px; flex-shrink: 0; }

        .sidebar-user {
            padding: 14px 18px;
            background: rgba(0,0,0,.18);
            border-top: 1px solid rgba(255,255,255,.1);
        }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 13px; flex-shrink: 0;
        }
        .user-name  { color: #fff; font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role  { color: rgba(255,255,255,.45); font-size: 11px; }

        /* ── MAIN ── */
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; }
        .topbar {
            background: #fff; padding: 14px 28px;
            border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .topbar-title { font-size: 17px; font-weight: 700; color: #1e293b; }
        .topbar-sub   { font-size: 12px; color: #64748b; margin-top: 1px; }
        .page-body    { padding: 24px 28px; }

        /* ── CARDS ── */
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.07), 0 1px 2px rgba(0,0,0,.04); }
        .card-header { border-bottom: 1px solid #f1f5f9; background: #fff; border-radius: 12px 12px 0 0 !important; padding: 14px 20px; }
        .stat-card {
            border-radius: 12px; padding: 18px 20px;
            display: flex; align-items: center; gap: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,.07);
        }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 21px; flex-shrink: 0;
        }
        .stat-num   { font-size: 26px; font-weight: 800; line-height: 1; }
        .stat-label { font-size: 12px; color: #64748b; margin-top: 3px; }

        /* ── UPLOAD ── */
        .upload-zone {
            border: 2px dashed #cbd5e1; border-radius: 10px;
            padding: 22px 16px; text-align: center; cursor: pointer;
            transition: all .2s; background: #f8fafc; min-height: 140px;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .upload-zone:hover { border-color: var(--accent); background: #eff6ff; }
        .upload-zone.has-file { border-color: var(--accent); background: #eff6ff; border-style: solid; }
        .upload-zone i.upload-icon { font-size: 30px; color: #94a3b8; margin-bottom: 6px; }
        .upload-zone.has-file i.upload-icon { color: var(--accent); }
        .preview-img { max-height: 140px; border-radius: 8px; margin-top: 8px; display: none; max-width: 100%; }

        /* ── CHECKLIST ── */
        .checklist-item {
            padding: 11px 14px; border: 1.5px solid #e2e8f0; border-radius: 9px;
            display: flex; align-items: center; gap: 10px; cursor: pointer;
            transition: all .18s; background: #fff; margin-bottom: 0; width: 100%;
        }
        .checklist-item:hover  { border-color: var(--accent); background: #eff6ff; }
        .checklist-item.checked { border-color: #22c55e; background: #f0fdf4; }
        .checklist-item input  { width: 17px; height: 17px; cursor: pointer; accent-color: #22c55e; flex-shrink: 0; }

        /* ── ALERTS ── */
        .alert { border: none; border-radius: 10px; }
        .alert-success { background: #f0fdf4; color: #166534; border-left: 4px solid #22c55e; }
        .alert-danger   { background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444; }
        .alert-warning  { background: #fffbeb; color: #92400e; border-left: 4px solid #f59e0b; }

        /* ── TABLE ── */
        .table th { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: #64748b; background: #f8fafc; padding: 10px 16px; }
        .table td { vertical-align: middle; font-size: 13.5px; padding: 10px 16px; }
        .table-hover tbody tr:hover { background: #f8fafc; }

        /* ── SUBMIT BTN ── */
        #btnSubmit:disabled { cursor: not-allowed; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .page-body { padding: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ═══════════════════════════════════════════════ --}}
{{-- SIDEBAR --}}
{{-- ═══════════════════════════════════════════════ --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        {{-- ╔══════════════════════════════════════╗
             ║   LOGO SPACE — taruh logo.png di     ║
             ║   public/images/logo.png             ║
             ╚══════════════════════════════════════╝ --}}
        <div class="logo-box">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Logo SipKel">
            @else
                <div class="logo-placeholder">
                    <i class="bi bi-mortarboard-fill"></i>
                    Logo SipKel
                </div>
            @endif
        </div>
        <div class="app-name">SipKel</div>
        <div class="app-sub">Sistem Piket Kelas</div>
    </div>

    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <div class="nav-section">Menu Utama</div>
            <a href="/dashboard" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <div class="nav-section">Manajemen</div>
            <a href="/admin/jadwal" class="sidebar-link {{ request()->is('admin/jadwal') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> Jadwal Piket
            </a>
            <a href="/admin/laporan" class="sidebar-link {{ request()->is('admin/laporan*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Laporan Piket
            </a>
            <a href="/admin/siswa" class="sidebar-link {{ request()->is('admin/siswa') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Kelola Siswa
            </a>
        @else
            <div class="nav-section">Menu</div>
            <a href="/dashboard" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Beranda
            </a>
            <a href="/piket" class="sidebar-link {{ request()->is('piket') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i> Form Piket
            </a>
            <a href="/riwayat" class="sidebar-link {{ request()->is('riwayat') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Riwayat Piket
            </a>
        @endif
    </nav>

    <div class="sidebar-user">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div style="min-width:0;">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role_label }} · Kelas {{ auth()->user()->kelas }}</div>
            </div>
        </div>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn btn-sm w-100"
                    style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.75);border:1px solid rgba(255,255,255,.2);border-radius:7px;font-size:12px;">
                <i class="bi bi-box-arrow-left me-1"></i> Keluar
            </button>
        </form>
    </div>
</div>

{{-- ═══════════════════════════════════════════════ --}}
{{-- MAIN CONTENT --}}
{{-- ═══════════════════════════════════════════════ --}}
<div class="main-content">
    <div class="topbar">
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-sub">@yield('page-sub', now()->isoFormat('dddd, D MMMM YYYY'))</div>
        </div>
        <button class="btn btn-sm d-md-none border-0" onclick="document.getElementById('sidebar').classList.toggle('open')">
            <i class="bi bi-list fs-4 text-secondary"></i>
        </button>
    </div>

    <div class="page-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>