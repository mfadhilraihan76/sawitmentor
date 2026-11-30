<<<<<<< HEAD
@extends('layouts.petani-panel')
@section('title', 'Manajemen Kebun')
@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0">Manajemen Kebun</h4>
            <small class="text-muted">Daftar kebun milik petani.</small>
        </div>
        <a href="{{ route('kebun.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Kebun</a>
    </div>
    @include('partials.flash')
    <form method="GET" action="{{ route('kebun.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari nama kebun...">
        <button class="btn btn-dark">Cari</button>
        @if (request('q'))<a href="{{ route('kebun.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
    </form>
    <div class="card shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>No</th><th>Nama Kebun</th><th>Petani</th><th>Lokasi</th><th class="text-end">Luas (ha)</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
            @forelse ($kebun as $i => $k)
                <tr>
                    <td>{{ $kebun->firstItem() + $i }}</td>
                    <td class="fw-semibold">{{ $k->nama_kebun }}</td>
                    <td>{{ $k->petani->nama ?? '-' }}</td>
                    <td>{{ $k->lokasi }}</td>
                    <td class="text-end">{{ number_format($k->luas_lahan, 2, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('kebun.edit', $k) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('kebun.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kebun ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data kebun.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $kebun->links() }}</div>
</div>
@endsection
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Kebun - SawitMentor</title>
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

        .sidebar {
            width: 245px; min-height: 100vh; background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; padding: 20px 16px;
            display: flex; flex-direction: column; z-index: 1000;
        }
        .brand-box {
            background: #ffffff; border-radius: 14px; padding: 12px 16px;
            display: flex; align-items: center; gap: 10px; margin-bottom: 26px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .brand-icon {
            width: 32px; height: 32px; border-radius: 8px; background: #e0f2fe; color: #0284c7;
            display: flex; align-items: center; justify-content: center; font-size: 18px;
        }
        .brand-text { font-weight: 800; font-size: 17px; color: #091e36; letter-spacing: -0.3px; }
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

        .main-wrapper { margin-left: 245px; padding: 20px 28px 40px; }
        .main-wrapper { padding-top: 0 !important; }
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
            background: #ffffff; padding: 6px 14px 6px 8px; border-radius: 999px;
            display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: #1e293b;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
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

        .hero-card {
            background: linear-gradient(120deg, #ffffff 0%, #f0f9ff 65%, #e0f2fe 100%);
            border-radius: 20px; padding: 26px 30px; border: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
            gap: 16px; margin-bottom: 22px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        }
        .hero-tag {
            display: inline-flex; align-items: center; gap: 6px; background: #dcfce7; color: #15803d;
            font-size: 11px; font-weight: 800; padding: 5px 12px; border-radius: 999px; margin-bottom: 10px;
        }
        .hero-title { font-size: 26px; font-weight: 800; color: #091e36; margin: 0 0 6px; letter-spacing: -0.5px; }
        .hero-desc { font-size: 13.5px; color: #64748b; margin: 0; max-width: 540px; line-height: 1.5; }
        .btn-ekspor {
            background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b;
            font-weight: 700; font-size: 13px; padding: 10px 18px; border-radius: 12px;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-tambah {
            background: #0284c7; border: none; color: #ffffff; font-weight: 700; font-size: 13px;
            padding: 10px 20px; border-radius: 12px; display: inline-flex; align-items: center; gap: 8px;
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.25);
        }
        .btn-tambah:hover { background: #0369a1; color: #fff; }

        .stat-card {
            background: #ffffff; border-radius: 18px; padding: 18px 20px; border: 1px solid #e2e8f0;
            display: flex; align-items: center; gap: 16px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.02);
        }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 21px; flex-shrink: 0;
        }
        .stat-label { font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 2px; }
        .stat-val { font-size: 22px; font-weight: 800; color: #091e36; line-height: 1.2; }

        .filter-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin: 22px 0; }
        .search-box {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
            padding: 9px 16px; display: flex; align-items: center; gap: 10px; width: 340px; max-width: 100%;
        }
        .search-box input { border: none; outline: none; width: 100%; font-size: 13.5px; color: #1e293b; }
        .filter-pills { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .pill-btn {
            background: #ffffff; border: 1px solid #e2e8f0; color: #475569; font-size: 13px;
            font-weight: 700; padding: 8px 16px; border-radius: 10px; cursor: pointer; transition: 0.2s;
        }
        .pill-btn.active { background: var(--navy-dark); color: #ffffff; border-color: var(--navy-dark); }

        .panel-card {
            background: #ffffff; border-radius: 20px; padding: 22px 24px; border: 1px solid #e2e8f0;
            height: 100%; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
        }
        .badge-ilustrasi { background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 8px; }
        .map-wrapper { background: #f8fafc; border-radius: 14px; padding: 12px; margin: 14px 0; border: 1px solid #e2e8f0; }
        .map-legend { display: flex; gap: 18px; flex-wrap: wrap; font-size: 12px; color: #475569; font-weight: 600; }
        .dot-legend { width: 10px; height: 10px; border-radius: 3px; display: inline-block; margin-right: 6px; }

        .prod-row { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; font-size: 13px; }
        .prod-name { width: 52px; font-weight: 600; color: #475569; }
        .prod-bar-bg { flex: 1; height: 9px; background: #e2e8f0; border-radius: 999px; overflow: hidden; }
        .prod-bar-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #38bdf8, #0284c7); }
        .prod-val { width: 46px; text-align: right; font-weight: 800; color: #091e36; }
        .insight-box { background: #e0f2fe; color: #0369a1; border-radius: 12px; padding: 12px 14px; font-size: 12.5px; margin-top: 22px; line-height: 1.45; }

        .blok-card {
            background: #ffffff; border-radius: 20px; padding: 22px; border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02); transition: transform 0.2s;
        }
        .blok-card:hover { transform: translateY(-3px); }
        .blok-avatar {
            width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center;
            justify-content: center; font-weight: 800; font-size: 17px;
        }
        .status-badge-aktif { background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
        .status-badge-rawat { background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
        .metrics-box {
            background: #f8fafc; border-radius: 14px; padding: 12px;
            display: grid; grid-template-columns: repeat(3, 1fr); text-align: center; margin: 16px 0;
        }
        .metric-val { font-size: 14px; font-weight: 800; color: #091e36; }
        .metric-lbl { font-size: 11px; color: #64748b; font-weight: 600; }
        .prog-track { height: 7px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin: 6px 0 18px; }
        .btn-detail {
            background: var(--navy-dark); color: #ffffff; font-weight: 700; font-size: 13px;
            border: none; border-radius: 12px; padding: 10px 16px; width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-detail:hover { background: #0f2d4f; color: #fff; }
        .btn-action-icon {
            width: 42px; height: 42px; border-radius: 12px; border: 1px solid #e2e8f0;
            background: #ffffff; color: #475569; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .btn-action-icon:hover { background: #f1f5f9; color: #0284c7; }
        .btn-delete-icon:hover { background: #fee2e2; color: #dc2626; border-color: #fecaca; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="brand-box" style="padding: 10px 12px; justify-content: center;">
            <img src="{{ asset('images/logo-sawitmentor.png') }}" alt="SawitMentor" style="max-width: 100%; height: 38px; object-fit: contain;">
        </div>

        
                <a href="{{ route('admin.dashboard') }}" class="nav-link-custom">
            <i class="bi bi-house-door"></i> Dashboard
        </a>

        <div class="menu-label">DATA MASTER</div>

        <a href="/petani" class="nav-link-custom">
            <i class="bi bi-person"></i> Petani
        </a>
        <a href="/kebun" class="nav-link-custom active">
            <i class="bi bi-diagram-3-fill"></i> Kebun
        </a>
        <a href="/panen" class="nav-link-custom">
            <i class="bi bi-basket"></i> Panen
        </a>
        <a href="/harga-tbs" class="nav-link-custom">
            <i class="bi bi-cash-coin"></i> Harga TBS
        </a>
<a href="{{ route('history.index') }}" class="nav-link-custom">
            <i class="bi bi-cash-coin"></i> History
        </a>
    </aside>

    <div class="main-wrapper">
        <div class="topbar">
            <span class="role-badge">ADMIN</span>
            </a>
                    <a href="{{ route('profile.index') }}" class="text-decoration-none bg-white border rounded-pill px-3 py-1 d-inline-flex align-items-center gap-2 shadow-sm" title="Edit Profil">@if(Auth::user()->avatar)<img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="rounded-circle object-fit-cover" style="width:26px;height:26px;">@else<span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width:26px;height:26px;background:#e0f2fe;color:#0284c7;font-size:0.78rem;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>@endif<span class="fw-medium text-dark" style="font-size:0.875rem;">{{ Auth::user()->name }}</span></a></a>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="hero-card">
            <div>
                <div class="hero-tag"><i class="bi bi-tree"></i> MANAJEMEN LAHAN SAWIT</div>
                <h1 class="hero-title">Data Master Kebun</h1>
                <p class="hero-desc">Kelola lahan kelapa sawit, pantau luas, jumlah pohon, dan produktivitas setiap blok kebun dalam satu tempat.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn-ekspor" onclick="window.print()">
                    <i class="bi bi-download"></i> Ekspor
                </button>
                <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahKebun">
                    <i class="bi bi-plus-lg"></i> Tambah Kebun
                </button>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dcfce7; color:#16a34a;"><i class="bi bi-tree"></i></div>
                    <div>
                        <div class="stat-label">Jumlah Kebun</div>
                        <div class="stat-val">{{ $totalKebun }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;"><i class="bi bi-grid-1x2"></i></div>
                    <div>
                        <div class="stat-label">Total Luas Lahan</div>
                        <div class="stat-val">{{ number_format($totalLuas, 1, ',', '.') }} ha</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7; color:#d97706;"><i class="bi bi-flower1"></i></div>
                    <div>
                        <div class="stat-label">Total Pohon</div>
                        <div class="stat-val">{{ number_format($totalPohon, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#ede9fe; color:#4f46e5;"><i class="bi bi-speedometer2"></i></div>
                    <div>
                        <div class="stat-label">Rata-rata Produktivitas</div>
                        <div class="stat-val">{{ $avgProd }}%</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="search-box">
                <i class="bi bi-search text-muted"></i>
                <input type="text" id="searchKebun" placeholder="Cari nama kebun atau petani..." onkeyup="filterKebun()">
            </div>
            <div class="filter-pills">
                <button class="pill-btn active" onclick="setStatusFilter('all', this)">Semua</button>
                <button class="pill-btn" onclick="setStatusFilter('Aktif', this)">Aktif</button>
                <button class="pill-btn" onclick="setStatusFilter('Perlu Perawatan', this)">Perlu Perawatan</button>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="panel-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold m-0" style="font-size:16px;">Peta Blok Kebun</h5>
                        <span class="badge-ilustrasi">Ilustrasi</span>
                    </div>
                    <div class="map-wrapper">
                        <svg viewBox="0 0 680 265" width="100%" height="auto" xmlns="http://www.w3.org/2000/svg">
                            <rect width="680" height="265" rx="10" fill="#eef4f8"/>
                            <polygon points="35,28 190,34 195,128 35,124" fill="#6ee7b7" stroke="#34d399" stroke-width="1.5"/>
                            <circle cx="115" cy="80" r="14" fill="#091e36"/>
                            <text x="115" y="85" text-anchor="middle" fill="#fff" font-size="12" font-weight="700">A</text>
                            <polygon points="212,26 355,34 358,128 216,130" fill="#4ade80" stroke="#22c55e" stroke-width="1.5"/>
                            <circle cx="285" cy="78" r="14" fill="#091e36"/>
                            <text x="285" y="83" text-anchor="middle" fill="#fff" font-size="12" font-weight="700">B</text>
                            <polygon points="376,34 525,36 520,128 378,128" fill="#a7f3d0" stroke="#6ee7b7" stroke-width="1.5"/>
                            <circle cx="450" cy="82" r="14" fill="#091e36"/>
                            <text x="450" y="87" text-anchor="middle" fill="#fff" font-size="12" font-weight="700">C</text>
                            <polygon points="48,144 196,144 198,195 50,192" fill="#86efac" stroke="#4ade80" stroke-width="1.5"/>
                            <circle cx="123" cy="170" r="14" fill="#091e36"/>
                            <text x="123" y="175" text-anchor="middle" fill="#fff" font-size="12" font-weight="700">D</text>
                            <polygon points="218,144 360,144 362,196 220,195" fill="#4ade80" stroke="#22c55e" stroke-width="1.5"/>
                            <circle cx="290" cy="170" r="14" fill="#091e36"/>
                            <text x="290" y="175" text-anchor="middle" fill="#fff" font-size="12" font-weight="700">E</text>
                            <polygon points="392,144 528,144 526,195 390,195" fill="#fcd34d" stroke="#f59e0b" stroke-width="1.5"/>
                            <circle cx="460" cy="169" r="14" fill="#091e36"/>
                            <text x="460" y="174" text-anchor="middle" fill="#fff" font-size="12" font-weight="700">F</text>
                            <path d="M35,212 Q210,196 380,210 T645,205 L645,245 L35,245 Z" fill="#bae6fd"/>
                            <text x="52" y="232" fill="#0369a1" font-size="11" font-weight="700">Sungai</text>
                        </svg>
                    </div>
                    <div class="map-legend">
                        <span><i class="dot-legend" style="background:#22c55e;"></i>Produktivitas tinggi</span>
                        <span><i class="dot-legend" style="background:#86efac;"></i>Sedang</span>
                        <span><i class="dot-legend" style="background:#f59e0b;"></i>Perlu perawatan</span>
                        <span><i class="dot-legend" style="background:#7dd3fc;"></i>Sungai</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel-card">
                    <h5 class="fw-bold m-0" style="font-size:16px;">Produksi per Kebun</h5>
                    <p class="text-muted mb-4" style="font-size:12px;">Akumulasi panen (kg)</p>
                    <div class="prod-row"><span class="prod-name">Blok A</span><div class="prod-bar-bg"><div class="prod-bar-fill" style="width:95%;"></div></div><span class="prod-val">3.420</span></div>
                    <div class="prod-row"><span class="prod-name">Blok D</span><div class="prod-bar-bg"><div class="prod-bar-fill" style="width:82%;"></div></div><span class="prod-val">2.980</span></div>
                    <div class="prod-row"><span class="prod-name">Blok B</span><div class="prod-bar-bg"><div class="prod-bar-fill" style="width:74%;"></div></div><span class="prod-val">2.640</span></div>
                    <div class="prod-row"><span class="prod-name">Blok E</span><div class="prod-bar-bg"><div class="prod-bar-fill" style="width:62%; background:#7dd3fc;"></div></div><span class="prod-val">2.210</span></div>
                    <div class="prod-row"><span class="prod-name">Blok C</span><div class="prod-bar-bg"><div class="prod-bar-fill" style="width:36%; background:#93c5fd;"></div></div><span class="prod-val">1.230</span></div>
                    <div class="insight-box"><strong>Blok A</strong> menjadi penyumbang panen terbesar bulan ini.</div>
                </div>
            </div>
        </div>

        <!-- Daftar Kartu Kebun Dinamis dari Database -->
        <div class="row g-3" id="kebunCardsContainer">
            @forelse($kebuns as $k)
                @php
                    $isAktif = $k->status === 'Aktif';
                    $avatarBg = $isAktif ? '#dcfce7' : '#fef3c7';
                    $avatarColor = $isAktif ? '#15803d' : '#d97706';
                    $barColor = $k->produktivitas >= 80 ? '#16a34a' : ($k->produktivitas >= 65 ? '#0284c7' : '#f59e0b');
                @endphp
                <div class="col-lg-4 col-md-6 kebun-item" data-status="{{ $k->status }}" data-search="{{ strtolower($k->nama_kebun . ' ' . $k->nama_petani) }}">
                    <div class="blok-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center gap-3">
                                <div class="blok-avatar" style="background:{{ $avatarBg }}; color:{{ $avatarColor }};">{{ $k->kode_blok }}</div>
                                <div>
                                    <h6 class="fw-bold m-0" style="font-size:15px;">{{ $k->nama_kebun }}</h6>
                                    <small class="text-muted">{{ $k->nama_petani }}</small>
                                </div>
                            </div>
                            <span class="{{ $isAktif ? 'status-badge-aktif' : 'status-badge-rawat' }}">{{ $k->status }}</span>
                        </div>
                        <div class="metrics-box">
                            <div><div class="metric-val">{{ number_format($k->luas, 1, ',', '.') }} ha</div><div class="metric-lbl">Luas</div></div>
                            <div><div class="metric-val">{{ number_format($k->jumlah_pohon, 0, ',', '.') }}</div><div class="metric-lbl">Pohon</div></div>
                            <div><div class="metric-val">{{ $k->umur_tanaman }} th</div><div class="metric-lbl">Umur</div></div>
                        </div>
                        <div class="d-flex justify-content-between" style="font-size:12px; font-weight:700;">
                            <span class="text-muted">Produktivitas</span>
                            <span style="color:{{ $barColor }};">{{ $k->produktivitas }}%</span>
                        </div>
                        <div class="prog-track">
                            <div style="width:{{ $k->produktivitas }}%; height:100%; background:{{ $barColor }}; border-radius:999px;"></div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn-detail" onclick="lihatDetail('{{ addslashes($k->nama_kebun) }}','{{ addslashes($k->nama_petani) }}','{{ number_format($k->luas, 1, ',', '.') }} ha','{{ number_format($k->jumlah_pohon, 0, ',', '.') }} pohon','{{ $k->umur_tanaman }} tahun','{{ $k->produktivitas }}% ({{ $k->status }})')">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </button>
                            <button type="button" class="btn-action-icon" title="Edit Kebun"
                                onclick="bukaEdit({{ $k->id }}, '{{ $k->kode_blok }}', '{{ addslashes($k->nama_kebun) }}', '{{ addslashes($k->nama_petani) }}', '{{ $k->luas }}', '{{ $k->jumlah_pohon }}', '{{ $k->umur_tanaman }}', '{{ $k->produktivitas }}', '{{ $k->status }}')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('kebun.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus {{ addslashes($k->nama_kebun) }}?')" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-icon btn-delete-icon" title="Hapus Kebun">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="panel-card text-center py-5">
                        <p class="text-muted mb-2">Belum ada data kebun tersimpan.</p>
                        <button class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahKebun"><i class="bi bi-plus-lg"></i> Tambah Kebun Pertama</button>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Tambah Kebun (POST ke kebun.store) -->
    <div class="modal fade" id="modalTambahKebun" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('kebun.store') }}" method="POST" class="modal-content border-0 rounded-4 p-2">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Tambah Data Kebun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-3">
                            <label class="form-label fw-semibold">Kode</label>
                            <input type="text" name="kode_blok" maxlength="3" class="form-control rounded-3 text-uppercase" placeholder="G" required>
                        </div>
                        <div class="col-9">
                            <label class="form-label fw-semibold">Nama Blok Kebun</label>
                            <input type="text" name="nama_kebun" class="form-control rounded-3" placeholder="Kebun Blok G" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Petani Pemilik</label>
                        <input type="text" name="nama_petani" class="form-control rounded-3" placeholder="Nama lengkap petani" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold">Luas (ha)</label>
                            <input type="number" step="0.1" name="luas" class="form-control rounded-3" placeholder="4.0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Pohon</label>
                            <input type="number" name="jumlah_pohon" class="form-control rounded-3" placeholder="560" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Umur (th)</label>
                            <input type="number" name="umur_tanaman" class="form-control rounded-3" placeholder="7" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Produktivitas (%)</label>
                            <input type="number" name="produktivitas" min="0" max="100" value="85" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status Lahan</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="Aktif">Aktif</option>
                                <option value="Perlu Perawatan">Perlu Perawatan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3">Simpan Kebun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kebun (PUT ke kebun.update) -->
    <div class="modal fade" id="modalEditKebun" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formEditKebun" method="POST" class="modal-content border-0 rounded-4 p-2">
                @csrf
                @method('PUT')
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Edit Data Kebun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-3">
                            <label class="form-label fw-semibold">Kode</label>
                            <input type="text" id="editKode" name="kode_blok" maxlength="3" class="form-control rounded-3 text-uppercase" required>
                        </div>
                        <div class="col-9">
                            <label class="form-label fw-semibold">Nama Blok Kebun</label>
                            <input type="text" id="editNama" name="nama_kebun" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Petani Pemilik</label>
                        <input type="text" id="editPetani" name="nama_petani" class="form-control rounded-3" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold">Luas (ha)</label>
                            <input type="number" step="0.1" id="editLuas" name="luas" class="form-control rounded-3" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Pohon</label>
                            <input type="number" id="editPohon" name="jumlah_pohon" class="form-control rounded-3" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Umur (th)</label>
                            <input type="number" id="editUmur" name="umur_tanaman" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Produktivitas (%)</label>
                            <input type="number" id="editProd" name="produktivitas" min="0" max="100" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status Lahan</label>
                            <select id="editStatus" name="status" class="form-select rounded-3">
                                <option value="Aktif">Aktif</option>
                                <option value="Perlu Perawatan">Perlu Perawatan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3">Update Kebun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail Kebun -->
    <div class="modal fade" id="modalDetailKebun" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-3">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="detNama">Detail Kebun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Petani Pemilik</span><strong id="detPetani">-</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Luas Lahan</span><strong id="detLuas">-</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Total Pohon</span><strong id="detPohon">-</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Umur Tanaman</span><strong id="detUmur">-</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Produktivitas</span><strong id="detProd">-</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentFilter = 'all';
        function setStatusFilter(status, btn) {
            currentFilter = status;
            document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterKebun();
        }
        function filterKebun() {
            const q = document.getElementById('searchKebun').value.toLowerCase();
            document.querySelectorAll('.kebun-item').forEach(card => {
                const matchStatus = currentFilter === 'all' || card.dataset.status === currentFilter;
                const matchText = card.dataset.search.includes(q);
                card.style.display = (matchStatus && matchText) ? '' : 'none';
            });
        }
        function lihatDetail(nama, petani, luas, pohon, umur, prod) {
            document.getElementById('detNama').innerText = nama;
            document.getElementById('detPetani').innerText = petani;
            document.getElementById('detLuas').innerText = luas;
            document.getElementById('detPohon').innerText = pohon;
            document.getElementById('detUmur').innerText = umur;
            document.getElementById('detProd').innerText = prod;
            new bootstrap.Modal(document.getElementById('modalDetailKebun')).show();
        }
        function bukaEdit(id, kode, nama, petani, luas, pohon, umur, prod, status) {
            document.getElementById('formEditKebun').action = '/kebun/' + id;
            document.getElementById('editKode').value = kode;
            document.getElementById('editNama').value = nama;
            document.getElementById('editPetani').value = petani;
            document.getElementById('editLuas').value = luas;
            document.getElementById('editPohon').value = pohon;
            document.getElementById('editUmur').value = umur;
            document.getElementById('editProd').value = prod;
            document.getElementById('editStatus').value = status;
            new bootstrap.Modal(document.getElementById('modalEditKebun')).show();
        }
    </script>
<script id="sawit-exact-layout">
document.addEventListener("DOMContentLoaded", function() {
    if (window.innerWidth < 992) return;

    // Cari elemen sidebar kiri gelap (berisi logo SawitMentor / menu Data Master)
    const sidebar = Array.from(document.querySelectorAll('aside, nav, div')).find(el => {
        const r = el.getBoundingClientRect();
        const bg = window.getComputedStyle(el).backgroundColor;
        return r.left <= 5 && r.width >= 180 && r.width <= 320 && r.height >= window.innerHeight * 0.75
               && bg !== 'rgba(0, 0, 0, 0)' && bg !== 'rgb(255, 255, 255)';
    });

    if (!sidebar) return;

    // Pastikan sidebar fixed di kiri dengan lebar pasti 250px
    const sbWidth = Math.round(sidebar.getBoundingClientRect().width) || 250;
    sidebar.style.setProperty('position', 'fixed', 'important');
    sidebar.style.setProperty('top', '0', 'important');
    sidebar.style.setProperty('left', '0', 'important');
    sidebar.style.setProperty('bottom', '0', 'important');
    sidebar.style.setProperty('width', sbWidth + 'px', 'important');
    sidebar.style.setProperty('z-index', '1030', 'important');

    // Dorong body / wrapper utama agar seluruh area konten dimulai tepat di kanan sidebar
    document.body.style.setProperty('padding-left', sbWidth + 'px', 'important');
    document.body.style.setProperty('overflow-x', 'hidden', 'important');

    // Jika ada elemen di dalam body yang tetap memakai margin-left negatif atau width 100vw, normalkan
    Array.from(document.body.children).forEach(child => {
        if (child === sidebar || child.tagName === 'SCRIPT' || child.tagName === 'STYLE') return;
        const cr = child.getBoundingClientRect();
        if (cr.left < sbWidth - 2) {
            child.style.setProperty('margin-left', '0px', 'important');
            child.style.setProperty('width', '100%', 'important');
        }
        child.style.setProperty('padding-left', '24px', 'important');
        child.style.setProperty('padding-right', '24px', 'important');
    });
});
</script>
<script id="sawit-topbar-fix">
document.addEventListener("DOMContentLoaded", function() {
    const profilePill = document.querySelector('a[title="Edit Profil"]');
    const logoutEl = Array.from(document.querySelectorAll('form[action*="logout"], a[href*="logout"], button'))
        .find(el => el.textContent.trim().includes('Logout'));
    const adminBadge = Array.from(document.querySelectorAll('span, div, small'))
        .find(el => el.children.length === 0 && el.textContent.trim() === 'ADMIN');

    if (logoutEl && profilePill) {
        // Ambil form pembungkus jika Logout berupa button di dalam <form>
        const logoutNode = logoutEl.closest('form') || logoutEl;

        // Cari baris header atas tempat ADMIN berada
        const topRow = adminBadge ? adminBadge.parentElement : logoutNode.parentElement;
        if (topRow) {
            topRow.style.setProperty('display', 'flex', 'important');
            topRow.style.setProperty('align-items', 'center', 'important');
            topRow.style.setProperty('justify-content', 'space-between', 'important');
            topRow.style.setProperty('width', '100%', 'important');
            topRow.style.setProperty('margin-bottom', '16px', 'important');

            if (adminBadge) {
                adminBadge.style.setProperty('margin-left', '0px', 'important');
            }

            // Satukan pill profil & tombol Logout dalam satu wadah di pojok kanan atas
            const rightBox = document.createElement('div');
            rightBox.style.setProperty('display', 'inline-flex', 'important');
            rightBox.style.setProperty('align-items', 'center', 'important');
            rightBox.style.setProperty('gap', '10px', 'important');
            rightBox.style.setProperty('margin-left', 'auto', 'important');

            logoutNode.style.setProperty('margin', '0', 'important');
            rightBox.appendChild(profilePill);
            rightBox.appendChild(logoutNode);
            topRow.appendChild(rightBox);
        }
    }
});
</script>
</body>
</html>
>>>>>>> origin/bagian-admin
