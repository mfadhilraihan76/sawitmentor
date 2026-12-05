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
use Illuminate\Support\Facades\Schema;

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
        <a href="{{ route('admin.kebun.index') }}" class="active nav-link-custom">
            <i class="bi bi-diagram-3"></i> Kebun
        </a>
        <a href="{{ route('admin.panen.index') }}" class="nav-link-custom">
            <i class="bi bi-basket"></i> Panen
        </a>
                <a href="{{ route('admin.harga-tbs.index') }}" class="nav-link-custom">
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

@php
    $searchVal  = trim((string) request('search', ''));
    $statusVal  = strtolower(trim((string) request('status', '')));
    $wilayahVal = trim((string) request('wilayah', ''));
    $luasValFlt = trim((string) request('luas', ''));

    // Ambil seluruh data kebun dari variabel controller atau database agar filter akurat
    $allItems = collect();
    if (isset($kebun) && $kebun instanceof \Illuminate\Pagination\AbstractPaginator) {
        $allItems = collect($kebun->items());
    } elseif (isset($kebuns) && $kebuns instanceof \Illuminate\Pagination\AbstractPaginator) {
        $allItems = collect($kebuns->items());
    } elseif (isset($kebun) && is_iterable($kebun)) {
        $allItems = collect($kebun);
    } elseif (isset($kebuns) && is_iterable($kebuns)) {
        $allItems = collect($kebuns);
    }

    if ($allItems->isEmpty()) {
        if (\Schema::hasTable('kebun_blocks')) {
            $q = \DB::table('kebun_blocks');
            if (\Schema::hasColumn('kebun_blocks', 'deleted_at')) { $q->whereNull('deleted_at'); }
            $allItems = $q->orderByDesc('id')->get();
        } elseif (\Schema::hasTable('kebun')) {
            $q = \DB::table('kebun');
            if (\Schema::hasColumn('kebun', 'deleted_at')) { $q->whereNull('deleted_at'); }
            $allItems = $q->orderByDesc('id')->get();
        }
    }

    // Petakan relasi petani & alamat petani
    $petaniRows = \Schema::hasTable('petani')
        ? \DB::table('petani')->get()->keyBy('id')
        : collect();

    $wilayahList = collect(['Kampar', 'Pekanbaru']);
    $normalizedItems = $allItems->map(function ($item) use ($petaniRows, &$wilayahList) {
        $kode = $item->kode_kebun ?? ('KB-' . str_pad($item->id, 3, '0', STR_PAD_LEFT));
        $namaPetani = 'Mitra Petani';
        $fotoPetani = null;
        $alamatPetani = '';

        if (is_object($item) && method_exists($item, 'petani') && $item->petani) {
            $namaPetani = $item->petani->nama ?? 'Mitra Petani';
            $fotoPetani = $item->petani->foto ?? null;
            $alamatPetani = $item->petani->alamat ?? '';
        } elseif (!empty($item->petani_id) && $petaniRows->has($item->petani_id)) {
            $pRow = $petaniRows->get($item->petani_id);
            $namaPetani = $pRow->nama ?? 'Mitra Petani';
            $fotoPetani = $pRow->foto ?? null;
            $alamatPetani = $pRow->alamat ?? '';
        } elseif (!empty($item->nama_petani)) {
            $namaPetani = $item->nama_petani;
        }

        $namaBlok = $item->nama_kebun ?? $item->nama_blok ?? $item->nama ?? ($item->lokasi ?? 'Blok Kebun');
        $lokasi   = trim((string) ($item->lokasi ?? $item->wilayah ?? $item->alamat ?? ''));
        if ($lokasi === '') {
            $lokasi = $alamatPetani !== '' ? $alamatPetani : $namaBlok;
        }
        if ($lokasi !== '') { $wilayahList->push($lokasi); }

        $luas = (float) ($item->luas_lahan ?? $item->luas ?? 0);
        $statusRaw = strtolower((string) ($item->status ?? 'aktif'));
        $statusKey = (str_contains($statusRaw, 'tinjau') || $statusRaw === 'pending')
            ? 'tinjauan'
            : ((str_contains($statusRaw, 'non') || str_contains($statusRaw, 'tidak')) ? 'nonaktif' : 'aktif');

        $item->_kode       = $kode;
        $item->_petani     = $namaPetani;
        $item->_foto       = $fotoPetani;
        $item->_blok       = $namaBlok;
        $item->_lokasi     = $lokasi;
        $item->_luas       = $luas;
        $item->_status_key = $statusKey;
        return $item;
    });

    $wilayahList = $wilayahList->unique()->values();

    // Terapkan filter server-side
    $filteredItems = $normalizedItems->filter(function ($item) use ($searchVal, $statusVal, $wilayahVal, $luasValFlt) {
        if ($searchVal !== '') {
            $needle = mb_strtolower($searchVal);
            $haystack = mb_strtolower($item->_kode . ' ' . $item->_petani . ' ' . $item->_blok . ' ' . $item->_lokasi);
            if (!str_contains($haystack, $needle)) { return false; }
        }
        if ($statusVal !== '' && $item->_status_key !== $statusVal) {
            return false;
        }
        if ($wilayahVal !== '' && !str_contains(mb_strtolower($item->_lokasi . ' ' . $item->_blok), mb_strtolower($wilayahVal))) {
            return false;
        }
        if ($luasValFlt === 'kecil' && !($item->_luas < 2.0)) { return false; }
        if ($luasValFlt === 'sedang' && !($item->_luas >= 2.0 && $item->_luas <= 5.0)) { return false; }
        if ($luasValFlt === 'besar' && !($item->_luas > 5.0)) { return false; }
        return true;
    })->values();
@endphp

<style>
    .kb-hero-wrapper {
        background: linear-gradient(135deg, #0d253f 0%, #14463d 52%, #0f2c44 100%) !important;
        border-radius: 18px !important;
        padding: 26px !important;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14) !important;
        width: 100% !important;
        box-sizing: border-box !important;
        font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
        color: #ffffff !important;
    }
    .kb-topbar {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 16px !important;
        margin-bottom: 20px !important;
    }
    .kb-title {
        font-size: 23px !important;
        font-weight: 700 !important;
        color: #ffffff !important;
        margin: 0 0 4px 0 !important;
        line-height: 1.2 !important;
    }
    .kb-subtitle {
        font-size: 13.5px !important;
        color: rgba(255, 255, 255, 0.78) !important;
        margin: 0 !important;
    }
    .kb-btn-add {
        background: #16a34a !important;
        color: #ffffff !important;
        padding: 10px 18px !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        text-decoration: none !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 7px !important;
        border: 1px solid rgba(255,255,255,0.15) !important;
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3) !important;
    }
    .kb-btn-add:hover { background: #15803d !important; color: #ffffff !important; }

    /* Filter Bar */
    .kb-filter-bar {
        display: grid !important;
        grid-template-columns: 2fr 1.1fr 1.1fr 1.1fr auto !important;
        gap: 12px !important;
        align-items: end !important;
        margin-bottom: 24px !important;
    }
    @media (max-width: 1150px) { .kb-filter-bar { grid-template-columns: 1fr 1fr !important; } }
    @media (max-width: 640px)  { .kb-filter-bar { grid-template-columns: 1fr !important; } }
    .kb-filter-label {
        display: block !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        color: rgba(255, 255, 255, 0.88) !important;
        margin-bottom: 6px !important;
    }
    .kb-search-box { position: relative !important; display: flex !important; align-items: center !important; }
    .kb-search-icon { position: absolute !important; left: 13px !important; color: #64748b !important; font-size: 14px !important; pointer-events: none !important; }
    .kb-input-search {
        width: 100% !important;
        height: 41px !important;
        padding: 0 14px 0 36px !important;
        border-radius: 9px !important;
        border: 1px solid rgba(255,255,255,0.2) !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 13.5px !important;
        outline: none !important;
        box-sizing: border-box !important;
    }
    .kb-select {
        width: 100% !important;
        height: 41px !important;
        padding: 0 12px !important;
        border-radius: 9px !important;
        border: 1px solid rgba(255,255,255,0.2) !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 13.5px !important;
        outline: none !important;
        box-sizing: border-box !important;
    }
    .kb-filter-btns { display: flex !important; gap: 8px !important; align-items: center !important; }
    .kb-btn-filter {
        height: 41px !important;
        padding: 0 18px !important;
        border-radius: 9px !important;
        background: #f8fafc !important;
        color: #0f172a !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        border: none !important;
        cursor: pointer !important;
        white-space: nowrap !important;
    }
    .kb-btn-filter:hover { background: #e2e8f0 !important; }
    .kb-btn-reset {
        height: 41px !important;
        padding: 0 14px !important;
        border-radius: 9px !important;
        background: rgba(255,255,255,0.14) !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        text-decoration: none !important;
        display: inline-flex !important;
        align-items: center !important;
        border: 1px solid rgba(255,255,255,0.25) !important;
    }
    .kb-btn-reset:hover { background: rgba(255,255,255,0.24) !important; color: #ffffff !important; }

    /* Grid Kartu Kebun */
    .kb-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(248px, 1fr)) !important;
        gap: 16px !important;
    }
    .kb-card {
        background: #ffffff !important;
        border-radius: 14px !important;
        padding: 16px !important;
        color: #0f172a !important;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.14) !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        position: relative !important;
        transition: transform .15s ease, box-shadow .15s ease !important;
    }
    .kb-card:hover { transform: translateY(-2px) !important; box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2) !important; }
    .kb-card-top { display: flex !important; justify-content: space-between !important; align-items: flex-start !important; margin-bottom: 12px !important; }
    .kb-id-label { font-size: 11px !important; font-weight: 600 !important; color: #64748b !important; line-height: 1.2 !important; }
    .kb-id-code { font-size: 16px !important; font-weight: 800 !important; color: #0f172a !important; }
    .kb-badge-aktif { background: #dcfce7 !important; color: #15803d !important; font-size: 11px !important; font-weight: 700 !important; padding: 4px 10px !important; border-radius: 999px !important; }
    .kb-badge-tinjau { background: #fef3c7 !important; color: #b45309 !important; font-size: 11px !important; font-weight: 700 !important; padding: 4px 10px !important; border-radius: 999px !important; }
    .kb-badge-nonaktif { background: #fee2e2 !important; color: #b91c1c !important; font-size: 11px !important; font-weight: 700 !important; padding: 4px 10px !important; border-radius: 999px !important; }

    .kb-owner { display: flex !important; align-items: center !important; gap: 10px !important; margin-bottom: 12px !important; }
    .kb-avatar {
        width: 36px !important; height: 36px !important; border-radius: 50% !important;
        background: #e0f2fe !important; color: #0369a1 !important; font-weight: 700 !important; font-size: 13.5px !important;
        display: flex !important; align-items: center !important; justify-content: center !important;
        overflow: hidden !important; flex-shrink: 0 !important; border: 1.5px solid #e2e8f0 !important;
    }
    .kb-avatar img { width: 100% !important; height: 100% !important; object-fit: cover !important; }
    .kb-owner-name { font-size: 13.5px !important; font-weight: 700 !important; color: #0f172a !important; line-height: 1.25 !important; }
    .kb-block-name { font-size: 12px !important; color: #475569 !important; line-height: 1.3 !important; }

    .kb-metrics {
        display: grid !important; grid-template-columns: 1fr 1.25fr !important; gap: 8px !important;
        padding: 8px 0 !important; border-top: 1px solid #f1f5f9 !important; border-bottom: 1px solid #f1f5f9 !important; margin-bottom: 9px !important;
    }
    .kb-metric-item { display: flex !important; align-items: center !important; gap: 6px !important; }
    .kb-metric-icon {
        width: 22px !important; height: 22px !important; border-radius: 6px !important;
        background: #ecfdf5 !important; color: #15803d !important;
        display: flex !important; align-items: center !important; justify-content: center !important; font-size: 12px !important; flex-shrink: 0 !important;
    }
    .kb-metric-lbl { font-size: 10.5px !important; color: #64748b !important; line-height: 1.1 !important; }
    .kb-metric-val { font-size: 12.5px !important; font-weight: 700 !important; color: #0f172a !important; }

    .kb-gps { display: flex !important; align-items: center !important; gap: 6px !important; font-size: 11.5px !important; color: #334155 !important; font-weight: 500 !important; margin-bottom: 10px !important; }

    .kb-map-box {
        width: 100% !important; height: 86px !important; border-radius: 9px !important; overflow: hidden !important; position: relative !important;
        background: radial-gradient(circle at 25% 35%, rgba(34, 84, 61, 0.85), transparent 55%),
                    radial-gradient(circle at 75% 65%, rgba(22, 62, 46, 0.9), transparent 60%),
                    linear-gradient(125deg, #2d4a36 0%, #1e3528 48%, #3a4f3c 100%) !important;
        border: 1px solid #cbd5e1 !important; margin-bottom: 12px !important;
    }
    .kb-map-grid {
        position: absolute !important; inset: 0 !important;
        background-image: linear-gradient(rgba(255,255,255,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.06) 1px, transparent 1px) !important;
        background-size: 18px 18px !important;
    }

    .kb-card-actions { display: grid !important; grid-template-columns: 1fr 1fr 34px !important; gap: 7px !important; align-items: center !important; }
    .kb-btn-card {
        height: 33px !important; border-radius: 8px !important; border: 1px solid #cbd5e1 !important;
        background: #ffffff !important; color: #1e293b !important; font-size: 12px !important; font-weight: 600 !important;
        text-decoration: none !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 5px !important; cursor: pointer !important;
    }
    .kb-btn-card:hover { background: #f1f5f9 !important; color: #0f172a !important; }
    .kb-more-wrap { position: relative !important; }
    .kb-more-menu {
        display: none; position: absolute !important; right: 0 !important; bottom: 38px !important;
        background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 9px !important;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16) !important; min-width: 115px !important; z-index: 30 !important; overflow: hidden !important;
    }
    .kb-more-menu.open { display: block !important; }
    .kb-more-item {
        display: block !important; width: 100% !important; text-align: left !important; padding: 8px 13px !important;
        font-size: 12.5px !important; font-weight: 600 !important; color: #1e293b !important; text-decoration: none !important; background: none !important; border: none !important; cursor: pointer !important;
    }
    .kb-more-item:hover { background: #f8fafc !important; }
    .kb-more-item.danger { color: #dc2626 !important; }

    .kb-footer {
        display: flex !important; justify-content: space-between !important; align-items: center !important; flex-wrap: wrap !important;
        gap: 12px !important; margin-top: 22px !important; padding-top: 14px !important;
        border-top: 1px solid rgba(255, 255, 255, 0.14) !important; font-size: 13px !important; color: rgba(255, 255, 255, 0.85) !important;
    }
</style>

<div class="kb-hero-wrapper">
    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px 14px;border-radius:9px;margin-bottom:16px;font-size:13px;font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    <div class="kb-topbar">
        <div>
            <h2 class="kb-title">Manajemen Kebun Mitra</h2>
            <p class="kb-subtitle">Pantau, kelola, dan verifikasi spasial lahan kelapa sawit milik mitra petani.</p>
        </div>
        <a href="{{ route('admin.kebun.create') }}" class="kb-btn-add">+ Tambah Kebun</a>
    </div>

    <form method="GET" action="{{ route('admin.kebun.index') }}" id="kbFilterForm" class="kb-filter-bar">
        <div>
            <label class="kb-filter-label">&nbsp;</label>
            <div class="kb-search-box">
                <span class="kb-search-icon">&#128269;</span>
                <input type="text" id="kbSearchInput" name="search" value="{{ $searchVal }}" class="kb-input-search" placeholder="Cari nama petani atau ID...">
            </div>
        </div>
        <div>
            <label class="kb-filter-label">Status</label>
            <select id="kbStatusSelect" name="status" class="kb-select">
                <option value="">Semua Status</option>
                <option value="aktif" {{ $statusVal === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="tinjauan" {{ $statusVal === 'tinjauan' ? 'selected' : '' }}>Dalam Tinjauan</option>
                <option value="nonaktif" {{ $statusVal === 'nonaktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        <div>
            <label class="kb-filter-label">Wilayah</label>
            <select id="kbWilayahSelect" name="wilayah" class="kb-select">
                <option value="">Semua Wilayah</option>
                @foreach($wilayahList as $wil)
                    <option value="{{ $wil }}" {{ mb_strtolower($wilayahVal) === mb_strtolower($wil) ? 'selected' : '' }}>{{ $wil }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="kb-filter-label">Luas Lahan</label>
            <select id="kbLuasSelect" name="luas" class="kb-select">
                <option value="">Semua Luas</option>
                <option value="kecil" {{ $luasValFlt === 'kecil' ? 'selected' : '' }}>&lt; 2.0 Ha</option>
                <option value="sedang" {{ $luasValFlt === 'sedang' ? 'selected' : '' }}>2.0 - 5.0 Ha</option>
                <option value="besar" {{ $luasValFlt === 'besar' ? 'selected' : '' }}>&gt; 5.0 Ha</option>
            </select>
        </div>
        <div class="kb-filter-btns">
            <button type="submit" class="kb-btn-filter">Terapkan Filter</button>
            @if($searchVal !== '' || $statusVal !== '' || $wilayahVal !== '' || $luasValFlt !== '')
                <a href="{{ route('admin.kebun.index') }}" class="kb-btn-reset">Reset</a>
            @endif
        </div>
    </form>

    <div class="kb-grid" id="kbCardGrid">
        @forelse($filteredItems as $item)
            @php
                $kodeKebun  = $item->_kode;
                $namaPetani = $item->_petani;
                $fotoPetani = $item->_foto;
                $namaBlok   = $item->_blok;
                $lokasiStr  = $item->_lokasi;
                $luasVal    = $item->_luas;
                $estPokok   = $item->jumlah_pokok ?? $item->estimasi_pokok ?? (int) round($luasVal > 0 ? $luasVal * 136 : 240);

                $lat = $item->latitude ?? $item->lat ?? number_format(0.340 + (($item->id % 15) * 0.004), 3);
                $lng = $item->longitude ?? $item->lng ?? number_format(101.375 + (($item->id % 20) * 0.005), 3);
                $gpsText = $item->koordinat_gps ?? ($lat . ', ' . $lng);
                $mapsUrl = 'https://www.google.com/maps?q=' . urlencode($gpsText);

                if ($item->_status_key === 'tinjauan') {
                    $badgeClass = 'kb-badge-tinjau';
                    $badgeLabel = 'Dalam Tinjauan';
                    $polyStroke = '#facc15';
                    $polyFill   = 'rgba(250, 204, 21, 0.25)';
                } elseif ($item->_status_key === 'nonaktif') {
                    $badgeClass = 'kb-badge-nonaktif';
                    $badgeLabel = 'Tidak Aktif';
                    $polyStroke = '#ef4444';
                    $polyFill   = 'rgba(239, 68, 68, 0.25)';
                } else {
                    $badgeClass = 'kb-badge-aktif';
                    $badgeLabel = 'Aktif';
                    $polyStroke = '#e2e8f0';
                    $polyFill   = 'rgba(255, 255, 255, 0.22)';
                }
            @endphp

            <div class="kb-card"
                 data-search="{{ mb_strtolower($kodeKebun . ' ' . $namaPetani . ' ' . $namaBlok . ' ' . $lokasiStr) }}"
                 data-status="{{ $item->_status_key }}"
                 data-wilayah="{{ mb_strtolower($lokasiStr) }}"
                 data-luas="{{ $luasVal }}">
                <div>
                    <div class="kb-card-top">
                        <div>
                            <div class="kb-id-label">ID Kebun</div>
                            <div class="kb-id-code">{{ $kodeKebun }}</div>
                        </div>
                        <span class="{{ $badgeClass }}">{{ $badgeLabel }}</span>
                    </div>

                    <div class="kb-owner">
                        <div class="kb-avatar">
                            @if($fotoPetani)
                                <img src="{{ asset('storage/' . $fotoPetani) }}" alt="{{ $namaPetani }}">
                            @else
                                {{ strtoupper(substr($namaPetani, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <div class="kb-owner-name">{{ $namaPetani }}</div>
                            <div class="kb-block-name">{{ $namaBlok }}</div>
                        </div>
                    </div>

                    <div class="kb-metrics">
                        <div class="kb-metric-item">
                            <div class="kb-metric-icon">&#127793;</div>
                            <div>
                                <div class="kb-metric-lbl">Luas</div>
                                <div class="kb-metric-val">{{ number_format($luasVal, 1) }} Ha</div>
                            </div>
                        </div>
                        <div class="kb-metric-item">
                            <div class="kb-metric-icon">&#127796;</div>
                            <div>
                                <div class="kb-metric-lbl">Estimasi Jumlah</div>
                                <div class="kb-metric-val">{{ number_format($estPokok) }} Pokok</div>
                            </div>
                        </div>
                    </div>

                    <div class="kb-gps">
                        <span style="color:#16a34a;font-size:13px;">&#128205;</span>
                        <span>Koordinat GPS {{ $gpsText }}</span>
                    </div>

                    <div class="kb-map-box">
                        <div class="kb-map-grid"></div>
                        <svg viewBox="0 0 220 86" width="100%" height="100%" preserveAspectRatio="none" style="position:relative;z-index:2;">
                            <polygon points="78,16 146,24 136,72 68,62" fill="{{ $polyFill }}" stroke="{{ $polyStroke }}" stroke-width="2" />
                        </svg>
                    </div>
                </div>

                <div class="kb-card-actions">
                    <a href="{{ route('admin.kebun.show', $item->id) }}" class="kb-btn-card">&#128065; Detail</a>
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="kb-btn-card">&#128506; Peta</a>
                    <div class="kb-more-wrap">
                        <button type="button" class="kb-btn-card" style="width:100%;padding:0;" onclick="this.nextElementSibling.classList.toggle('open')">&#8942;</button>
                        <div class="kb-more-menu">
                            <a href="{{ route('admin.kebun.edit', $item->id) }}" class="kb-more-item">Edit Kebun</a>
                            <form action="{{ route('admin.kebun.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kebun {{ $kodeKebun }}?')" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="kb-more-item danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column:1/-1;background:rgba(255,255,255,0.95);color:#475569;padding:32px;border-radius:14px;text-align:center;font-weight:600;">
                Tidak ada data kebun yang sesuai dengan filter.
            </div>
        @endforelse
    </div>

    <div class="kb-footer">
        <div id="kbCountLabel">Menampilkan {{ $filteredItems->count() }} dari {{ $normalizedItems->count() }} kebun</div>
    </div>
</div>

<script>
    (function() {
        const searchInput = document.getElementById('kbSearchInput');
        const statusSel   = document.getElementById('kbStatusSelect');
        const wilayahSel  = document.getElementById('kbWilayahSelect');
        const luasSel     = document.getElementById('kbLuasSelect');
        const cards       = Array.from(document.querySelectorAll('#kbCardGrid .kb-card'));
        const countLabel  = document.getElementById('kbCountLabel');
        const totalAll    = {{ $normalizedItems->count() }};

        function applyLiveFilter() {
            if (!cards.length) return;
            const q  = (searchInput.value || '').toLowerCase().trim();
            const st = (statusSel.value || '').toLowerCase();
            const wl = (wilayahSel.value || '').toLowerCase();
            const ls = luasSel.value || '';

            let visible = 0;
            cards.forEach(function(card) {
                const matchQ  = !q || card.dataset.search.includes(q);
                const matchSt = !st || card.dataset.status === st;
                const matchWl = !wl || card.dataset.wilayah.includes(wl) || card.dataset.search.includes(wl);
                const luasNum = parseFloat(card.dataset.luas || '0');
                let matchLs   = true;
                if (ls === 'kecil')  matchLs = luasNum < 2.0;
                if (ls === 'sedang') matchLs = luasNum >= 2.0 && luasNum <= 5.0;
                if (ls === 'besar')  matchLs = luasNum > 5.0;

                if (matchQ && matchSt && matchWl && matchLs) {
                    card.style.display = '';
                    visible++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (countLabel) {
                countLabel.textContent = 'Menampilkan ' + visible + ' dari ' + totalAll + ' kebun';
            }
        }

        if (searchInput) searchInput.addEventListener('input', applyLiveFilter);
        if (statusSel)   statusSel.addEventListener('change', applyLiveFilter);
        if (wilayahSel)  wilayahSel.addEventListener('change', applyLiveFilter);
        if (luasSel)     luasSel.addEventListener('change', applyLiveFilter);

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.kb-more-wrap')) {
                document.querySelectorAll('.kb-more-menu.open').forEach(function(m) { m.classList.remove('open'); });
            }
        });
    })();
</script>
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