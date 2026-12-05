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

        <a href="{{ route('admin.dashboard') }}" class="nav-link-custom active">
            <i class="bi bi-house-door-fill"></i> Dashboard
        </a>


        <a href="{{ route('admin.petani.index') }}" class="nav-link-custom">
            <i class="bi bi-person"></i> Petani
        </a>
        <a href="{{ route('admin.kebun.index') }}" class="nav-link-custom">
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
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h1 style="font-size:25px; font-weight:800; color:#091e36; margin:0; letter-spacing:-0.5px;">Dashboard SawitMentor</h1>
                </div>
                <p class="text-muted m-0" style="font-size:13.5px;">Pusat kendali produksi panen, harga TBS, dan kemitraan kebun kelapa sawit.</p>
            </div>
            <div class="date-box">
                <div style="font-size:11px; font-weight:800; color:#16a34a;"><i class="bi bi-circle-fill me-1" style="font-size:7px;"></i> SISTEM AKTIF • REAL-TIME</div>
                <div style="font-size:13.5px; font-weight:700; color:#091e36;">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </div>

        <!-- Navy Action Banner -->
        <div class="action-banner">
            <div>
                <div style="font-size:11px; font-weight:800; color:#7dd3fc; letter-spacing:0.06em; margin-bottom:6px;">PENCATATAN PANEN REAL-TIME</div>
                <h2 style="font-size:22px; font-weight:800; margin:0 0 6px;">Catat Hasil Panen TBS Hari Ini</h2>
                <p style="font-size:13px; color:#cbd5e1; margin:0 0 16px; max-width:520px;">Input berat timbangan tandan buah segar dari setiap blok kebun petani untuk menghitung akumulasi produksi dan pendapatan secara otomatis.</p>
                <a href="{{ route('admin.panen.index') }}" class="btn-cyan">+ Tambah Data Panen <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="glass-summary">
                <div style="font-size:11px; font-weight:700; color:#7dd3fc; letter-spacing:0.05em;">RINGKASAN PANEN</div>
                <div style="font-size:30px; font-weight:800; margin:4px 0;">{{ number_format($dbTotalBerat, 0, ',', '.') }} kg</div>
                <div style="font-size:12px; color:#cbd5e1;">Total akumulasi berat TBS</div>
            </div>
        </div>

        <!-- 4 Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="stat-label">Total Panen</div>
                        <div class="stat-val">{{ number_format($dbTotalBerat, 0, ',', '.') }} kg</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dcfce7; color:#16a34a;"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <div class="stat-label">Total Pendapatan</div>
                        <div class="stat-val">Rp{{ number_format($dbTotalPendapatan, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7; color:#d97706;"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="stat-label">Jumlah Petani</div>
                        <div class="stat-val">{{ $dbJumlahPetani }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#ede9fe; color:#4f46e5;"><i class="bi bi-tree"></i></div>
                    <div>
                        <div class="stat-label">Jumlah Kebun</div>
                        <div class="stat-val">{{ $dbJumlahKebun }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart & Tarif Pabrik Aktif -->
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="panel-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h5 class="fw-bold m-0" style="font-size:16px;">Tren Produksi Panen Bulanan (kg)</h5>
                            <small class="text-muted">Akumulasi berat tandan buah segar sepanjang tahun {{ date('Y') }}</small>
                        </div>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-3">Tahun {{ date('Y') }}</span>
                    </div>
                    <svg viewBox="0 0 650 165" width="100%" height="auto" class="mt-2">
                        <line x1="45" y1="25" x2="630" y2="25" stroke="#f1f5f9" stroke-width="1"/>
                        <line x1="45" y1="75" x2="630" y2="75" stroke="#f1f5f9" stroke-width="1"/>
                        <line x1="45" y1="125" x2="630" y2="125" stroke="#e2e8f0" stroke-width="1"/>
                        <text x="10" y="30" fill="#94a3b8" font-size="10">4.000</text>
                        <text x="10" y="79" fill="#94a3b8" font-size="10">2.000</text>
                        <text x="28" y="128" fill="#94a3b8" font-size="10">0</text>
                        <defs>
                            <linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#0284c7" stop-opacity="0.22"/>
                                <stop offset="100%" stop-color="#0284c7" stop-opacity="0.0"/>
                            </linearGradient>
                        </defs>
                        <path d="M50,95 Q105,82 155,78 T260,65 T365,52 T470,62 T575,55 L625,52 L625,125 L50,125 Z" fill="url(#areaGrad)"/>
                        <path d="M50,95 Q105,82 155,78 T260,65 T365,52 T470,62 T575,55 L625,52" fill="none" stroke="#0284c7" stroke-width="2.5"/>
                        <g fill="#64748b" font-size="10" text-anchor="middle">
                            <text x="50" y="146">Jan</text><text x="102" y="146">Feb</text><text x="155" y="146">Mar</text>
                            <text x="207" y="146">Apr</text><text x="260" y="146">Mei</text><text x="312" y="146">Jun</text>
                            <text x="365" y="146">Jul</text><text x="417" y="146">Agu</text><text x="470" y="146">Sep</text>
                            <text x="522" y="146">Okt</text><text x="575" y="146">Nov</text><text x="625" y="146">Des</text>
                        </g>
                    </svg>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="tarif-card">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span style="font-size:11px; font-weight:800; color:#7dd3fc; letter-spacing:0.06em;">TARIF PABRIK AKTIF</span>
                            <span class="badge bg-success rounded-pill" style="font-size:10px;"><i class="bi bi-check-circle me-1"></i>Terverifikasi</span>
                        </div>
                        <div style="font-size:12px; color:#cbd5e1;">Harga TBS Hari Ini</div>
                        <div style="font-size:34px; font-weight:800; line-height:1.15; margin:4px 0;">Rp{{ number_format($dbHargaTbs, 0, ',', '.') }}</div>
                        <div style="font-size:12px; color:#94a3b8;">per kilogram tandan buah segar</div>
                    </div>
                    <a href="{{ route('admin.harga-tbs.index') }}" class="btn-white-full mt-4">Update Harga TBS <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Aktivitas Panen Terbaru -->
        <div class="panel-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0" style="font-size:16px;">Aktivitas Panen Terbaru</h5>
                <a href="/panen" class="text-primary fw-bold text-decoration-none" style="font-size:13px;">Lihat semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kebun / Petani</th>
                            <th>Berat (kg)</th>
                            <th>Status</th>
                            <th class="text-end">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dbAktivitas as $act)
                            <tr>
                                <td class="fw-semibold">{{ \Carbon\Carbon::parse($act->tanggal_panen)->format('d M Y') }}</td>
                                <td>
                                    <div class="fw-bold">{{ $act->nama_kebun }}</div>
                                    <small class="text-muted">{{ $act->nama_petani }}</small>
                                </td>
                                <td class="fw-bold">{{ number_format($act->berat_kg, 0, ',', '.') }} kg</td>
                                <td>
                                    @if($act->status === 'Disetujui')
                                        <span class="badge-ok">Disetujui</span>
                                    @else
                                        <span class="badge-wait">{{ $act->status }}</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-success">Rp{{ number_format($act->total_pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data panen tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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



