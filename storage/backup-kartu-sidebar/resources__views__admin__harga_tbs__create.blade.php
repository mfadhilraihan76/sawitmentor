<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SawitMentor</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #07192d;
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --active-grad: linear-gradient(90deg, #38bdf8 0%, #0284c7 100%);
            --page-bg: #f1f5f9;
            --navy-dark: #091e36;
        }
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { margin: 0; background-color: var(--page-bg); color: #0f172a; overflow-x: hidden; }

        /* Sidebar */
        .sidebar {
            width: 245px; min-height: 100vh; background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; padding: 20px 16px;
            display: flex; flex-direction: column; z-index: 1000;
        }
        .brand-box { background: transparent; border-radius: 0; padding: 8px 6px 20px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; box-shadow: none; border-bottom: 1px solid rgba(255,255,255,0.08); } .brand-box img { width: 100% !important; max-width: 215px !important; height: auto !important; filter: drop-shadow(0 3px 10px rgba(0,0,0,0.35)); } 
        .menu-label {
            font-size: 11px; font-weight: 700; letter-spacing: 0.08em; color: #38bdf8;
            text-transform: uppercase; margin: 18px 12px 10px;
        }
        .nav-link-custom {
            display: flex; align-items: center; gap: 12px; padding: 11px 14px;
            border-radius: 12px; color: #cbd5e1; text-decoration: none;
            font-size: 14px; font-weight: 600; margin-bottom: 6px; transition: all 0.2s ease;
        }
        .nav-link-custom:hover { background: var(--sidebar-hover); color: #ffffff; }
        .nav-link-custom.active {
            background: var(--active-grad); color: #ffffff;
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
        }

        /* Main Wrapper & Sticky Topbar */
        .main-wrapper { margin-left: 245px; padding: 0 28px 40px; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #ffffff; border-bottom: 1px solid #e2e8f0;
            margin: 0 -28px 22px -28px; padding: 12px 28px;
            position: sticky; top: 0; z-index: 900;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
        .role-badge {
            background: #e0f2fe; color: #0284c7; font-size: 11px; font-weight: 800;
            padding: 5px 12px; border-radius: 8px; letter-spacing: 0.05em;
        }
        .user-area { display: flex; align-items: center; gap: 10px; }
        .user-pill {
            background: #f8fafc; border: 1px solid #e2e8f0; padding: 5px 14px 5px 8px; border-radius: 999px;
            display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: #1e293b;
        }
        .avatar-circle {
            width: 28px; height: 28px; border-radius: 50%; background: #e0f2fe; color: #0284c7;
            display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;
        }
        .btn-logout {
            background: #ffffff; border: 1px solid #e2e8f0; color: #475569; font-size: 13px;
            font-weight: 600; padding: 6px 14px; border-radius: 10px; display: flex; align-items: center; gap: 6px;
        }
        .btn-logout:hover { background: #fee2e2; color: #dc2626; border-color: #fecaca; }

        /* Title Header Card */
        .welcome-card {
            background: linear-gradient(120deg, #ffffff 0%, #f0f9ff 65%, #e0f2fe 100%);
            border-radius: 20px; padding: 24px 28px; border: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
            gap: 16px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        }
        .exec-tag {
            display: inline-flex; align-items: center; gap: 6px; background: #e0f2fe; color: #0284c7;
            font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 999px; margin-bottom: 8px;
        }
        .date-box {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 10px 16px; text-align: right;
        }

        /* Navy Action Banner */
        .action-banner {
            background: linear-gradient(125deg, #07192d 0%, #0c356a 65%, #0284c7 100%);
            border-radius: 20px; padding: 26px 30px; color: #ffffff;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
            gap: 20px; margin-bottom: 22px; box-shadow: 0 10px 26px rgba(7, 25, 45, 0.14);
        }
        .btn-cyan {
            background: #38bdf8; color: #07192d; font-weight: 800; font-size: 13px;
            padding: 10px 20px; border-radius: 12px; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px; border: none;
        }
        .btn-cyan:hover { background: #7dd3fc; color: #07192d; }
        .glass-summary {
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 16px; padding: 16px 22px; min-width: 240px;
        }

        /* Stat Cards */
        .stat-card {
            background: #ffffff; border-radius: 18px; padding: 18px 20px; border: 1px solid #e2e8f0;
            display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.02);
        }
        .stat-icon {
            width: 46px; height: 46px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;
        }
        .stat-label { font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 2px; }
        .stat-val { font-size: 21px; font-weight: 800; color: #091e36; line-height: 1.2; }

        /* Chart & Tarif Cards */
        .panel-card {
            background: #ffffff; border-radius: 20px; padding: 22px 24px; border: 1px solid #e2e8f0;
            height: 100%; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
        }
        .tarif-card {
            background: linear-gradient(155deg, #07192d 0%, #0f2e54 100%);
            border-radius: 20px; padding: 24px; color: #ffffff; height: 100%;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .btn-white-full {
            background: #ffffff; color: #07192d; font-weight: 800; font-size: 13px;
            padding: 11px 16px; border-radius: 12px; text-align: center; text-decoration: none;
            display: block; transition: 0.2s;
        }
        .btn-white-full:hover { background: #e0f2fe; color: #07192d; }

        /* Table */
        .table thead th {
            background: #f8fafc; color: #64748b; font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e2e8f0; padding: 12px 14px;
        }
        .table tbody td { padding: 13px 14px; vertical-align: middle; font-size: 13.5px; border-bottom: 1px solid #f1f5f9; }
        .badge-ok { background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
        .badge-wait { background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
    </style>
<style id="user-menu-css">
    .user-menu { position: relative; }
    .user-menu > summary { list-style: none; cursor: pointer; user-select: none; }
    .user-menu > summary::-webkit-details-marker { display: none; }
    .user-menu > summary:hover { border-color: #bae6fd; background: #f0f9ff; }
    .um-caret { font-size: 11px; color: #64748b; transition: transform .15s; }
    .user-menu[open] .um-caret { transform: rotate(180deg); }
    .um-panel { position: absolute; right: 0; top: calc(100% + 8px); min-width: 235px; background: #fff; border: 1px solid #e2e8f0;
                border-radius: 14px; box-shadow: 0 12px 32px rgba(15,23,42,.12); padding: 6px; z-index: 1000; }
    .um-head { padding: 10px 12px 8px; border-bottom: 1px solid #f1f5f9; margin-bottom: 6px; }
    .um-name { font-weight: 700; font-size: 13.5px; color: #0f172a; }
    .um-role { font-size: 11px; font-weight: 600; color: #0284c7; margin-top: 2px; }
    .um-item { display: flex; align-items: center; gap: 9px; width: 100%; padding: 9px 12px; border: 0; background: transparent;
               border-radius: 9px; font-size: 13px; font-weight: 600; color: #334155; text-decoration: none; text-align: left; cursor: pointer; }
    .um-item:hover { background: #f0f9ff; color: #0284c7; }
    .um-danger:hover { background: #fee2e2; color: #dc2626; }
</style>
</head>
<body>
    @php

        $dbTotalBerat = \Schema::hasTable('panen_records')
            ? \DB::table('panen_records')->where('status', 'Disetujui')->sum('berat_kg')
            : ($totalPanen ?? 0);

        $dbTotalPendapatan = \Schema::hasTable('panen_records')
            ? \DB::table('panen_records')->where('status', 'Disetujui')->sum('total_pendapatan')
            : ($totalPendapatan ?? 0);

        $dbJumlahKebun = \Schema::hasTable('kebun_blocks')
            ? \DB::table('kebun_blocks')->count()
            : ($jumlahKebun ?? 0);

        $dbJumlahPetani = \Schema::hasTable('users')
            ? \DB::table('users')->where('role', '!=', 'admin')->count()
            : ($jumlahPetani ?? 0);

        $dbHargaTbs = \Schema::hasTable('harga_tbs_records')
            ? (\DB::table('harga_tbs_records')->where('status', 'Aktif')->value('harga_per_kg') ?? 2450)
            : ($hargaTbs ?? 2450);

        $dbAktivitas = \Schema::hasTable('panen_records')
            ? \DB::table('panen_records')->orderByDesc('tanggal_panen')->orderByDesc('id')->limit(5)->get()
            : collect();
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand-box">
            @if(file_exists(public_path('images/logo-sawitmentor-transparan.png')))
                <img src="{{ asset('images/logo-sawitmentor-transparan.png') . '?v=3' }}" alt="SawitMentor" style="max-width: 100%; height: 38px; object-fit: contain;">
            @else
                <span style="font-weight:800; font-size:17px; color:#091e36;"><i class="bi bi-tree-fill text-primary me-1"></i> SawitMentor</span>
            @endif
        </div>

        <a href="{{ route('admin.dashboard') }}" class="nav-link-custom ">
            <i class="bi bi-house-door-fill"></i> Dashboard
        </a>


        <a href="{{ route('admin.petani.index') }}" class=" nav-link-custom">
            <i class="bi bi-person"></i> Petani
        </a>
        <a href="{{ route('admin.kebun.index') }}" class="nav-link-custom">
            <i class="bi bi-diagram-3"></i> Kebun
        </a>
        <a href="{{ route('admin.panen.index') }}" class="nav-link-custom">
            <i class="bi bi-basket"></i> Panen
        </a>
                <a href="{{ route('admin.harga-tbs.index') }}" class="active nav-link-custom">
            <i class="bi bi-cash-coin"></i> Harga TBS
        </a>
<div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.1);">
            <div style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12); border-radius: 14px; padding: 12px; display: flex; align-items: center; gap: 11px;">
                <div style="width: 38px; height: 38px; border-radius: 11px; background: linear-gradient(135deg, #38bdf8, #0284c7); color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 15px; flex-shrink: 0;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'L', 0, 1)) }}
                </div>
                <div style="overflow: hidden; flex: 1;">
                    <div style="color: #ffffff; font-weight: 700; font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ auth()->user()->name ?? 'liska' }}
                    </div>
                    <div style="color: #38bdf8; font-size: 11px; font-weight: 600;">
                        <i class="bi bi-patch-check-fill me-1"></i>Administrator
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <!-- Sticky Topbar -->
        <div class="topbar">
            <span></span>
            <div class="user-area">
                <details class="user-menu">
                    <summary class="user-pill">
                        <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->name ?? 'L', 0, 1)) }}</div>
                        <span>{{ auth()->user()->name ?? 'liska' }}</span>
                        <i class="bi bi-chevron-down um-caret"></i>
                    </summary>
                    <div class="um-panel">
                        <div class="um-head">
                            <div class="um-name">{{ auth()->user()->name ?? 'liska' }}</div>
                            <div class="um-role"><i class="bi bi-patch-check-fill"></i> {{ strtolower(auth()->user()->role ?? '') === 'admin' ? 'Administrator' : 'Petani' }}</div>
                        </div>
                        <a class="um-item" href="{{ route('profile.index') }}"><i class="bi bi-person-gear"></i> Profil &amp; pengaturan</a>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="um-item um-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                        </form>
                    </div>
                </details>
            </div>
        </div>

        <!-- Welcome Header Card -->
        <div class="welcome-card">
            
<style>
    .sm-card { background:#ffffff !important; border-radius:16px !important; padding:28px !important; box-shadow:0 4px 20px rgba(15,23,42,.06) !important; border:1px solid #e2e8f0 !important; width:100% !important; box-sizing:border-box !important; font-family:'Inter',system-ui,-apple-system,sans-serif !important; }
    .sm-header { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:16px !important; margin-bottom:24px !important; }
    .sm-title { font-size:24px !important; font-weight:700 !important; color:#0f172a !important; margin:0 0 4px 0 !important; line-height:1.2 !important; }
    .sm-sub { font-size:13.5px !important; color:#64748b !important; margin:0 !important; }
    .sm-actions { display:flex !important; gap:10px !important; flex-wrap:wrap !important; align-items:center !important; }
    .btn-sm-green { background:#15803d !important; color:#ffffff !important; padding:10px 18px !important; border-radius:8px !important; font-weight:600 !important; font-size:13.5px !important; text-decoration:none !important; display:inline-flex !important; align-items:center !important; gap:6px !important; border:none !important; cursor:pointer !important; box-shadow:0 1px 2px rgba(0,0,0,.05) !important; }
    .btn-sm-green:hover { background:#166534 !important; color:#ffffff !important; }
.btn-sm-blue:hover { background:#0369a1 !important; color:#ffffff !important; }
    .sm-filter { display:grid !important; grid-template-columns:2.2fr 1.1fr 1.2fr auto !important; gap:14px !important; align-items:end !important; margin-bottom:22px !important; }
    @media(max-width:900px){ .sm-filter { grid-template-columns:1fr !important; } }
    .sm-filter label { display:block !important; font-size:12.5px !important; font-weight:600 !important; color:#334155 !important; margin-bottom:6px !important; }
    .sm-input, .sm-select { width:100% !important; height:42px !important; padding:0 14px !important; border:1px solid #cbd5e1 !important; border-radius:8px !important; font-size:13.5px !important; color:#1e293b !important; background:#ffffff !important; box-sizing:border-box !important; outline:none !important; }
    .sm-input:focus, .sm-select:focus { border-color:#0284c7 !important; box-shadow:0 0 0 3px rgba(2,132,199,.12) !important; }
    .btn-sm-dark { height:42px !important; padding:0 22px !important; background:#1e293b !important; color:#ffffff !important; border:none !important; border-radius:8px !important; font-weight:600 !important; font-size:13.5px !important; cursor:pointer !important; }
    .btn-sm-dark:hover { background:#0f172a !important; }
    .sm-table-wrap { overflow-x:auto !important; border:1px solid #e2e8f0 !important; border-radius:10px !important; background:#ffffff !important; }
    .sm-table { width:100% !important; border-collapse:collapse !important; font-size:13.5px !important; text-align:left !important; margin:0 !important; }
    .sm-table th { background:#f8fafc !important; color:#334155 !important; font-weight:700 !important; padding:13px 16px !important; border-bottom:1px solid #e2e8f0 !important; white-space:nowrap !important; }
    .sm-table td { padding:13px 16px !important; border-bottom:1px solid #f1f5f9 !important; color:#1e293b !important; vertical-align:middle !important; }
    .sm-table tr:last-child td { border-bottom:none !important; }
    .sm-table tr:hover td { background:#f8fafc !important; }
    .sm-user { display:flex !important; align-items:center !important; gap:10px !important; font-weight:600 !important; color:#0f172a !important; }
    .sm-avatar { width:34px !important; height:34px !important; border-radius:50% !important; background:#e0f2fe !important; color:#0369a1 !important; display:inline-flex !important; align-items:center !important; justify-content:center !important; font-weight:700 !important; font-size:13px !important; overflow:hidden !important; flex-shrink:0 !important; }
    .sm-avatar img { width:100% !important; height:100% !important; object-fit:cover !important; }
    .badge-aktif { display:inline-block !important; background:#dcfce7 !important; color:#15803d !important; padding:4px 12px !important; border-radius:999px !important; font-size:12px !important; font-weight:600 !important; }
    .badge-nonaktif { display:inline-block !important; background:#fee2e2 !important; color:#b91c1c !important; padding:4px 12px !important; border-radius:999px !important; font-size:12px !important; font-weight:600 !important; }
    .badge-pending { display:inline-block !important; background:#fef3c7 !important; color:#b45309 !important; padding:4px 12px !important; border-radius:999px !important; font-size:12px !important; font-weight:600 !important; }
    .act-group { display:flex !important; gap:6px !important; justify-content:center !important; align-items:center !important; }
    .act-detail { display:inline-block !important; border:1px solid #93c5fd !important; background:#eff6ff !important; color:#1d4ed8 !important; padding:5px 11px !important; border-radius:6px !important; font-size:12px !important; font-weight:600 !important; text-decoration:none !important; }
    .act-detail:hover { background:#dbeafe !important; }
    .act-edit { display:inline-block !important; border:1px solid #fde047 !important; background:#fefce8 !important; color:#a16207 !important; padding:5px 11px !important; border-radius:6px !important; font-size:12px !important; font-weight:600 !important; text-decoration:none !important; }
    .act-edit:hover { background:#fef9c3 !important; }
    .act-hapus { display:inline-block !important; border:1px solid #fca5a5 !important; background:#fef2f2 !important; color:#b91c1c !important; padding:5px 11px !important; border-radius:6px !important; font-size:12px !important; font-weight:600 !important; cursor:pointer !important; }
    .act-hapus:hover { background:#fee2e2 !important; }
    .sm-footer { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:12px !important; margin-top:18px !important; font-size:13px !important; color:#64748b !important; }
</style>

<style>
        :root {
            --sidebar-bg: #07192d;
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --active-grad: linear-gradient(90deg, #38bdf8 0%, #0284c7 100%);
            --page-bg: #f1f5f9;
            --navy-dark: #091e36;
        }
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { margin: 0; background-color: var(--page-bg); color: #0f172a; overflow-x: hidden; }

        /* Sidebar */
        .sidebar {
            width: 245px; min-height: 100vh; background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; padding: 20px 16px;
            display: flex; flex-direction: column; z-index: 1000;
        }
        .brand-box { background: transparent; border-radius: 0; padding: 4px 0; display: flex; align-items: center; justify-content: center; margin-bottom: 26px; box-shadow: none; } 
        .menu-label {
            font-size: 11px; font-weight: 700; letter-spacing: 0.08em; color: #38bdf8;
            text-transform: uppercase; margin: 18px 12px 10px;
        }
        .nav-link-custom {
            display: flex; align-items: center; gap: 12px; padding: 11px 14px;
            border-radius: 12px; color: #cbd5e1; text-decoration: none;
            font-size: 14px; font-weight: 600; margin-bottom: 6px; transition: all 0.2s ease;
        }
        .nav-link-custom:hover { background: var(--sidebar-hover); color: #ffffff; }
        .nav-link-custom.active {
            background: var(--active-grad); color: #ffffff;
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
        }

        /* Main Wrapper & Sticky Topbar */
        .main-wrapper { margin-left: 245px; padding: 0 28px 40px; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #ffffff; border-bottom: 1px solid #e2e8f0;
            margin: 0 -28px 22px -28px; padding: 12px 28px;
            position: sticky; top: 0; z-index: 900;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
        .role-badge {
            background: #e0f2fe; color: #0284c7; font-size: 11px; font-weight: 800;
            padding: 5px 12px; border-radius: 8px; letter-spacing: 0.05em;
        }
        .user-area { display: flex; align-items: center; gap: 10px; }
        .user-pill {
            background: #f8fafc; border: 1px solid #e2e8f0; padding: 5px 14px 5px 8px; border-radius: 999px;
            display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: #1e293b;
        }
        .avatar-circle {
            width: 28px; height: 28px; border-radius: 50%; background: #e0f2fe; color: #0284c7;
            display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;
        }
        .btn-logout {
            background: #ffffff; border: 1px solid #e2e8f0; color: #475569; font-size: 13px;
            font-weight: 600; padding: 6px 14px; border-radius: 10px; display: flex; align-items: center; gap: 6px;
        }
        .btn-logout:hover { background: #fee2e2; color: #dc2626; border-color: #fecaca; }

        /* Title Header Card */
        .welcome-card {
            background: linear-gradient(120deg, #ffffff 0%, #f0f9ff 65%, #e0f2fe 100%);
            border-radius: 20px; padding: 24px 28px; border: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
            gap: 16px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        }
        .exec-tag {
            display: inline-flex; align-items: center; gap: 6px; background: #e0f2fe; color: #0284c7;
            font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 999px; margin-bottom: 8px;
        }
        .date-box {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 10px 16px; text-align: right;
        }

        /* Navy Action Banner */
        .action-banner {
            background: linear-gradient(125deg, #07192d 0%, #0c356a 65%, #0284c7 100%);
            border-radius: 20px; padding: 26px 30px; color: #ffffff;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
            gap: 20px; margin-bottom: 22px; box-shadow: 0 10px 26px rgba(7, 25, 45, 0.14);
        }
        .btn-cyan {
            background: #38bdf8; color: #07192d; font-weight: 800; font-size: 13px;
            padding: 10px 20px; border-radius: 12px; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px; border: none;
        }
        .btn-cyan:hover { background: #7dd3fc; color: #07192d; }
        .glass-summary {
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 16px; padding: 16px 22px; min-width: 240px;
        }

        /* Stat Cards */
        .stat-card {
            background: #ffffff; border-radius: 18px; padding: 18px 20px; border: 1px solid #e2e8f0;
            display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.02);
        }
        .stat-icon {
            width: 46px; height: 46px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;
        }
        .stat-label { font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 2px; }
        .stat-val { font-size: 21px; font-weight: 800; color: #091e36; line-height: 1.2; }

        /* Chart & Tarif Cards */
        .panel-card {
            background: #ffffff; border-radius: 20px; padding: 22px 24px; border: 1px solid #e2e8f0;
            height: 100%; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
        }
        .tarif-card {
            background: linear-gradient(155deg, #07192d 0%, #0f2e54 100%);
            border-radius: 20px; padding: 24px; color: #ffffff; height: 100%;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .btn-white-full {
            background: #ffffff; color: #07192d; font-weight: 800; font-size: 13px;
            padding: 11px 16px; border-radius: 12px; text-align: center; text-decoration: none;
            display: block; transition: 0.2s;
        }
        .btn-white-full:hover { background: #e0f2fe; color: #07192d; }

        /* Table */
        .table thead th {
            background: #f8fafc; color: #64748b; font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e2e8f0; padding: 12px 14px;
        }
        .table tbody td { padding: 13px 14px; vertical-align: middle; font-size: 13.5px; border-bottom: 1px solid #f1f5f9; }
        .badge-ok { background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
        .badge-wait { background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
    </style>
<style id="user-menu-css">
    .user-menu { position: relative; }
    .user-menu > summary { list-style: none; cursor: pointer; user-select: none; }
    .user-menu > summary::-webkit-details-marker { display: none; }
    .user-menu > summary:hover { border-color: #bae6fd; background: #f0f9ff; }
    .um-caret { font-size: 11px; color: #64748b; transition: transform .15s; }
    .user-menu[open] .um-caret { transform: rotate(180deg); }
    .um-panel { position: absolute; right: 0; top: calc(100% + 8px); min-width: 235px; background: #fff; border: 1px solid #e2e8f0;
                border-radius: 14px; box-shadow: 0 12px 32px rgba(15,23,42,.12); padding: 6px; z-index: 1000; }
    .um-head { padding: 10px 12px 8px; border-bottom: 1px solid #f1f5f9; margin-bottom: 6px; }
    .um-name { font-weight: 700; font-size: 13.5px; color: #0f172a; }
    .um-role { font-size: 11px; font-weight: 600; color: #0284c7; margin-top: 2px; }
    .um-item { display: flex; align-items: center; gap: 9px; width: 100%; padding: 9px 12px; border: 0; background: transparent;
               border-radius: 9px; font-size: 13px; font-weight: 600; color: #334155; text-decoration: none; text-align: left; cursor: pointer; }
    .um-item:hover { background: #f0f9ff; color: #0284c7; }
    .um-danger:hover { background: #fee2e2; color: #dc2626; }
</style>
</head>
<body>
    @php

        $dbTotalBerat = \Schema::hasTable('panen_records')
            ? \DB::table('panen_records')->where('status', 'Disetujui')->sum('berat_kg')
            : ($totalPanen ?? 0);

        $dbTotalPendapatan = \Schema::hasTable('panen_records')
            ? \DB::table('panen_records')->where('status', 'Disetujui')->sum('total_pendapatan')
            : ($totalPendapatan ?? 0);

        $dbJumlahKebun = \Schema::hasTable('kebun_blocks')
            ? \DB::table('kebun_blocks')->count()
            : ($jumlahKebun ?? 0);

        $dbJumlahPetani = \Schema::hasTable('users')
            ? \DB::table('users')->where('role', '!=', 'admin')->count()
            : ($jumlahPetani ?? 0);

        $dbHargaTbs = \Schema::hasTable('harga_tbs_records')
            ? (\DB::table('harga_tbs_records')->where('status', 'Aktif')->value('harga_per_kg') ?? 2450)
            : ($hargaTbs ?? 2450);

        $dbAktivitas = \Schema::hasTable('panen_records')
            ? \DB::table('panen_records')->orderByDesc('tanggal_panen')->orderByDesc('id')->limit(5)->get()
            : collect();
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand-box">
            @if(file_exists(public_path('images/logo-sawitmentor-transparan.png')))
                <img src="{{ asset('images/logo-sawitmentor-transparan.png') . '?v=3' }}" alt="SawitMentor" style="max-width: 100%; height: 38px; object-fit: contain;">
            @else
                <span style="font-weight:800; font-size:17px; color:#091e36;"><i class="bi bi-tree-fill text-primary me-1"></i> SawitMentor</span>
            @endif
        </div>

        <a href="{{ route('admin.dashboard') }}" class="nav-link-custom ">
            <i class="bi bi-house-door-fill"></i> Dashboard
        </a>


        <a href="{{ route('admin.petani.index') }}" class=" nav-link-custom">
            <i class="bi bi-person"></i> Petani
        </a>
        <a href="{{ route('admin.kebun.index') }}" class="nav-link-custom">
            <i class="bi bi-diagram-3"></i> Kebun
        </a>
        <a href="{{ route('admin.panen.index') }}" class="nav-link-custom">
            <i class="bi bi-basket"></i> Panen
        </a>
                <a href="{{ route('admin.harga-tbs.index') }}" class="active nav-link-custom">
            <i class="bi bi-cash-coin"></i> Harga TBS
        </a>
<div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.1);">
            <div style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12); border-radius: 14px; padding: 12px; display: flex; align-items: center; gap: 11px;">
                <div style="width: 38px; height: 38px; border-radius: 11px; background: linear-gradient(135deg, #38bdf8, #0284c7); color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 15px; flex-shrink: 0;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'L', 0, 1)) }}
                </div>
                <div style="overflow: hidden; flex: 1;">
                    <div style="color: #ffffff; font-weight: 700; font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ auth()->user()->name ?? 'liska' }}
                    </div>
                    <div style="color: #38bdf8; font-size: 11px; font-weight: 600;">
                        <i class="bi bi-patch-check-fill me-1"></i>Administrator
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <!-- Sticky Topbar -->
        <div class="topbar">
            <span></span>
            <div class="user-area">
                <details class="user-menu">
                    <summary class="user-pill">
                        <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->name ?? 'L', 0, 1)) }}</div>
                        <span>{{ auth()->user()->name ?? 'liska' }}</span>
                        <i class="bi bi-chevron-down um-caret"></i>
                    </summary>
                    <div class="um-panel">
                        <div class="um-head">
                            <div class="um-name">{{ auth()->user()->name ?? 'liska' }}</div>
                            <div class="um-role"><i class="bi bi-patch-check-fill"></i> {{ strtolower(auth()->user()->role ?? '') === 'admin' ? 'Administrator' : 'Petani' }}</div>
                        </div>
                        <a class="um-item" href="{{ route('profile.index') }}"><i class="bi bi-person-gear"></i> Profil &amp; pengaturan</a>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="um-item um-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                        </form>
                    </div>
                </details>
            </div>
        </div>

        <!-- Welcome Header Card -->
        <div class="welcome-card">
            
<style>
    .sm-card { background:#ffffff !important; border-radius:16px !important; padding:28px !important; box-shadow:0 4px 20px rgba(15,23,42,.06) !important; border:1px solid #e2e8f0 !important; width:100% !important; box-sizing:border-box !important; font-family:'Inter',system-ui,-apple-system,sans-serif !important; }
    .sm-header { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:16px !important; margin-bottom:24px !important; }
    .sm-title { font-size:24px !important; font-weight:700 !important; color:#0f172a !important; margin:0 0 4px 0 !important; line-height:1.2 !important; }
    .sm-sub { font-size:13.5px !important; color:#64748b !important; margin:0 !important; }
    .sm-actions { display:flex !important; gap:10px !important; flex-wrap:wrap !important; align-items:center !important; }
    .btn-sm-green { background:#15803d !important; color:#ffffff !important; padding:10px 18px !important; border-radius:8px !important; font-weight:600 !important; font-size:13.5px !important; text-decoration:none !important; display:inline-flex !important; align-items:center !important; gap:6px !important; border:none !important; cursor:pointer !important; box-shadow:0 1px 2px rgba(0,0,0,.05) !important; }
    .btn-sm-green:hover { background:#166534 !important; color:#ffffff !important; }
.btn-sm-blue:hover { background:#0369a1 !important; color:#ffffff !important; }
    .sm-filter { display:grid !important; grid-template-columns:2.2fr 1.1fr 1.2fr auto !important; gap:14px !important; align-items:end !important; margin-bottom:22px !important; }
    @media(max-width:900px){ .sm-filter { grid-template-columns:1fr !important; } }
    .sm-filter label { display:block !important; font-size:12.5px !important; font-weight:600 !important; color:#334155 !important; margin-bottom:6px !important; }
    .sm-input, .sm-select { width:100% !important; height:42px !important; padding:0 14px !important; border:1px solid #cbd5e1 !important; border-radius:8px !important; font-size:13.5px !important; color:#1e293b !important; background:#ffffff !important; box-sizing:border-box !important; outline:none !important; }
    .sm-input:focus, .sm-select:focus { border-color:#0284c7 !important; box-shadow:0 0 0 3px rgba(2,132,199,.12) !important; }
    .btn-sm-dark { height:42px !important; padding:0 22px !important; background:#1e293b !important; color:#ffffff !important; border:none !important; border-radius:8px !important; font-weight:600 !important; font-size:13.5px !important; cursor:pointer !important; }
    .btn-sm-dark:hover { background:#0f172a !important; }
    .sm-table-wrap { overflow-x:auto !important; border:1px solid #e2e8f0 !important; border-radius:10px !important; background:#ffffff !important; }
    .sm-table { width:100% !important; border-collapse:collapse !important; font-size:13.5px !important; text-align:left !important; margin:0 !important; }
    .sm-table th { background:#f8fafc !important; color:#334155 !important; font-weight:700 !important; padding:13px 16px !important; border-bottom:1px solid #e2e8f0 !important; white-space:nowrap !important; }
    .sm-table td { padding:13px 16px !important; border-bottom:1px solid #f1f5f9 !important; color:#1e293b !important; vertical-align:middle !important; }
    .sm-table tr:last-child td { border-bottom:none !important; }
    .sm-table tr:hover td { background:#f8fafc !important; }
    .sm-user { display:flex !important; align-items:center !important; gap:10px !important; font-weight:600 !important; color:#0f172a !important; }
    .sm-avatar { width:34px !important; height:34px !important; border-radius:50% !important; background:#e0f2fe !important; color:#0369a1 !important; display:inline-flex !important; align-items:center !important; justify-content:center !important; font-weight:700 !important; font-size:13px !important; overflow:hidden !important; flex-shrink:0 !important; }
    .sm-avatar img { width:100% !important; height:100% !important; object-fit:cover !important; }
    .badge-aktif { display:inline-block !important; background:#dcfce7 !important; color:#15803d !important; padding:4px 12px !important; border-radius:999px !important; font-size:12px !important; font-weight:600 !important; }
    .badge-nonaktif { display:inline-block !important; background:#fee2e2 !important; color:#b91c1c !important; padding:4px 12px !important; border-radius:999px !important; font-size:12px !important; font-weight:600 !important; }
    .badge-pending { display:inline-block !important; background:#fef3c7 !important; color:#b45309 !important; padding:4px 12px !important; border-radius:999px !important; font-size:12px !important; font-weight:600 !important; }
    .act-group { display:flex !important; gap:6px !important; justify-content:center !important; align-items:center !important; }
    .act-detail { display:inline-block !important; border:1px solid #93c5fd !important; background:#eff6ff !important; color:#1d4ed8 !important; padding:5px 11px !important; border-radius:6px !important; font-size:12px !important; font-weight:600 !important; text-decoration:none !important; }
    .act-detail:hover { background:#dbeafe !important; }
    .act-edit { display:inline-block !important; border:1px solid #fde047 !important; background:#fefce8 !important; color:#a16207 !important; padding:5px 11px !important; border-radius:6px !important; font-size:12px !important; font-weight:600 !important; text-decoration:none !important; }
    .act-edit:hover { background:#fef9c3 !important; }
    .act-hapus { display:inline-block !important; border:1px solid #fca5a5 !important; background:#fef2f2 !important; color:#b91c1c !important; padding:5px 11px !important; border-radius:6px !important; font-size:12px !important; font-weight:600 !important; cursor:pointer !important; }
    .act-hapus:hover { background:#fee2e2 !important; }
    .sm-footer { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:12px !important; margin-top:18px !important; font-size:13px !important; color:#64748b !important; }
</style>

<style>
    .sm-form-card { background:#ffffff !important; border-radius:16px !important; padding:28px !important; box-shadow:0 4px 20px rgba(15,23,42,.06) !important; border:1px solid #e2e8f0 !important; width:100% !important; box-sizing:border-box !important; font-family:'Inter',system-ui,-apple-system,sans-serif !important; }
    .sm-form-head { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:14px !important; padding-bottom:20px !important; border-bottom:1px solid #e2e8f0 !important; margin-bottom:24px !important; }
    .sm-badge { display:inline-block !important; background:#e0f2fe !important; color:#0369a1 !important; font-size:11px !important; font-weight:700 !important; padding:4px 10px !important; border-radius:6px !important; margin-bottom:6px !important; }
    .sm-title { font-size:22px !important; font-weight:700 !important; color:#0f172a !important; margin:0 0 4px 0 !important; }
    .sm-form-wrap { max-width:680px !important; }
    .sm-group { margin-bottom:18px !important; }
    .sm-label { display:block !important; font-size:13px !important; font-weight:600 !important; color:#1e293b !important; margin-bottom:7px !important; }
    .sm-control { width:100% !important; padding:11px 14px !important; border:1px solid #cbd5e1 !important; border-radius:10px !important; font-size:14px !important; color:#0f172a !important; background:#f8fafc !important; box-sizing:border-box !important; outline:none !important; }
    .sm-control:focus { background:#ffffff !important; border-color:#0284c7 !important; box-shadow:0 0 0 3px rgba(2,132,199,.14) !important; }
    .sm-actions { display:flex !important; justify-content:space-between !important; align-items:center !important; gap:12px !important; padding-top:18px !important; margin-top:24px !important; border-top:1px solid #e2e8f0 !important; }
    .sm-btn-cancel { background:#f1f5f9 !important; color:#334155 !important; padding:10px 20px !important; border-radius:10px !important; font-weight:600 !important; font-size:13.5px !important; text-decoration:none !important; border:1px solid #cbd5e1 !important; }
    .sm-btn-save { background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important; color:#ffffff !important; padding:10px 24px !important; border-radius:10px !important; font-weight:600 !important; font-size:13.5px !important; border:none !important; cursor:pointer !important; }
</style>

<div class="sm-form-card">
    <div class="sm-form-head">
        <div>
            <span class="sm-badge">DATA MASTER &bull; HARGA TBS</span>
            <h2 class="sm-title">Tambah Harga TBS Baru</h2>
            <p style="font-size:13.5px;color:#64748b;margin:0;">Input harga Tandan Buah Segar per kilogram beserta tanggal berlaku</p>
        </div>
        <a href="{{ route('admin.harga-tbs.index') }}" class="sm-btn-cancel">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.harga-tbs.store') }}" method="POST" class="sm-form-wrap">
        @csrf
        <div class="sm-group">
            <label class="sm-label">Tanggal Berlaku</label>
            <input type="date" name="tanggal_berlaku" class="sm-control" value="{{ old('tanggal_berlaku', date('Y-m-d')) }}" required>
        </div>
        <div class="sm-group">
            <label class="sm-label">Wilayah / Keterangan</label>
            <input type="text" name="wilayah" class="sm-control" value="{{ old('wilayah') }}" placeholder="Contoh: Kampar / Pekanbaru - Periode Mingguan">
        </div>
        <div class="sm-group">
            <label class="sm-label">Harga Per Kg (Rp)</label>
            <input type="number" step="1" name="harga_per_kg" class="sm-control" value="{{ old('harga_per_kg') }}" placeholder="Contoh: 2850" required>
        </div>
        <div class="sm-actions">
            <a href="{{ route('admin.harga-tbs.index') }}" class="sm-btn-cancel">Batal</a>
            <button type="submit" class="sm-btn-save">Simpan Harga TBS</button>
        </div>
    </form>
</div>
</div>

</div>
</div>
<script id="user-menu-js">
    document.addEventListener('click', function (e) {
        document.querySelectorAll('details.user-menu[open]').forEach(function (d) {
            if (!d.contains(e.target)) d.removeAttribute('open');
        });
    });
</script>
</body>
</html>