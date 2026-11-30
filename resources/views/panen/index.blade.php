<<<<<<< HEAD
@extends('layouts.petani-panel')
@section('title', 'Data Panen')
@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0">Data Panen</h4>
            <small class="text-muted">Riwayat hasil panen dan pendapatan.</small>
        </div>
        <a href="{{ route('panen.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Catat Panen</a>
    </div>
    @include('partials.flash')
    <form method="GET" action="{{ route('panen.index') }}" class="row g-2 mb-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small mb-1">Kebun</label>
            <select name="kebun_id" class="form-select">
                <option value="">Semua kebun</option>
                @foreach ($kebun as $k)
                    <option value="{{ $k->id }}" @selected(request('kebun_id') == $k->id)>{{ $k->nama_kebun }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><label class="form-label small mb-1">Dari</label><input type="date" name="dari" value="{{ request('dari') }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label small mb-1">Sampai</label><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control"></div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-dark">Filter</button>
            <a href="{{ route('panen.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
    <div class="card shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Tanggal</th><th>Petani</th><th>Kebun</th><th class="text-end">Berat (kg)</th><th class="text-end">Harga/kg</th><th class="text-end">Pendapatan</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
            @forelse ($panen as $p)
                <tr>
                    <td>{{ $p->tanggal_panen->format('d/m/Y') }}</td>
                    <td>{{ $p->kebun->petani->nama ?? '-' }}</td>
                    <td>{{ $p->kebun->nama_kebun ?? '-' }}</td>
                    <td class="text-end">{{ number_format($p->berat_kg, 0, ',', '.') }}</td>
                    <td class="text-end">Rp{{ number_format($p->hargaTbs->harga_per_kg ?? 0, 0, ',', '.') }}</td>
                    <td class="text-end fw-semibold">Rp{{ number_format($p->total_pendapatan, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('panen.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('panen.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data panen ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data panen.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $panen->links() }}</div>
</div>
@endsection
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Panen - SawitMentor</title>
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
            display: inline-flex; align-items: center; gap: 6px; background: #e0f2fe; color: #0284c7;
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
        .stat-val { font-size: 20px; font-weight: 800; color: #091e36; line-height: 1.2; }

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

        .table-card {
            background: #ffffff; border-radius: 20px; padding: 22px 24px; border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
        }
        .table thead th {
            background: #f8fafc; color: #64748b; font-size: 11.5px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e2e8f0; padding: 13px 14px;
        }
        .table tbody td { padding: 14px; vertical-align: middle; font-size: 13.5px; border-bottom: 1px solid #f1f5f9; }
        .badge-ok { background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; padding: 5px 11px; border-radius: 999px; }
        .badge-wait { background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 700; padding: 5px 11px; border-radius: 999px; }
        .badge-reject { background: #fee2e2; color: #dc2626; font-size: 11px; font-weight: 700; padding: 5px 11px; border-radius: 999px; }
        .btn-icon-sm {
            width: 34px; height: 34px; border-radius: 9px; border: 1px solid #e2e8f0;
            background: #ffffff; color: #475569; display: inline-flex; align-items: center; justify-content: center;
        }
        .btn-icon-sm:hover { background: #f1f5f9; color: #0284c7; }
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
        <a href="/kebun" class="nav-link-custom">
            <i class="bi bi-diagram-3"></i> Kebun
        </a>
        <a href="/panen" class="nav-link-custom active">
            <i class="bi bi-basket-fill"></i> Panen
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
                <div class="hero-tag"><i class="bi bi-basket"></i> REKAPITULASI HASIL PANEN TBS</div>
                <h1 class="hero-title">Data Master Panen</h1>
                <p class="hero-desc">Catat timbangan tandan buah segar (TBS), verifikasi laporan setor panen dari petani, dan pantau kalkulasi pendapatan otomatis.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn-ekspor" onclick="window.print()">
                    <i class="bi bi-download"></i> Ekspor
                </button>
                <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahPanen">
                    <i class="bi bi-plus-lg"></i> Catat Panen
                </button>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="stat-label">Total Berat Panen</div>
                        <div class="stat-val">{{ number_format($totalBerat, 0, ',', '.') }} kg</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dcfce7; color:#16a34a;"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <div class="stat-label">Total Pendapatan TBS</div>
                        <div class="stat-val">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7; color:#d97706;"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <div class="stat-label">Menunggu Verifikasi</div>
                        <div class="stat-val">{{ $jumlahMenunggu }} Laporan</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#ede9fe; color:#4f46e5;"><i class="bi bi-receipt"></i></div>
                    <div>
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-val">{{ $totalTransaksi }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="search-box">
                <i class="bi bi-search text-muted"></i>
                <input type="text" id="searchPanen" placeholder="Cari kode, nama petani, atau blok kebun..." onkeyup="filterPanen()">
            </div>
            <div class="filter-pills">
                <button class="pill-btn active" onclick="setFilterPanen('all', this)">Semua</button>
                <button class="pill-btn" onclick="setFilterPanen('Disetujui', this)">Disetujui</button>
                <button class="pill-btn" onclick="setFilterPanen('Menunggu', this)">Menunggu Verifikasi</button>
            </div>
        </div>

        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0" style="font-size:16px;">Riwayat Setoran & Timbangan Panen</h5>
                <span class="text-muted" style="font-size:12px;">Otomatis terhubung dengan laporan petani</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode & Tanggal</th>
                            <th>Petani & Blok Kebun</th>
                            <th>Berat (kg)</th>
                            <th>Harga TBS</th>
                            <th>Total Pendapatan</th>
                            <th>Kualitas</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($panens as $p)
                            <tr class="panen-row" data-status="{{ $p->status }}" data-search="{{ strtolower($p->kode_panen . ' ' . $p->nama_petani . ' ' . $p->nama_kebun) }}">
                                <td>
                                    <div class="fw-bold text-dark">{{ $p->kode_panen }}</div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($p->tanggal_panen)->format('d M Y') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $p->nama_petani }}</div>
                                    <small class="text-primary fw-semibold">{{ $p->nama_kebun }}</small>
                                </td>
                                <td class="fw-bold">{{ number_format($p->berat_kg, 0, ',', '.') }} kg</td>
                                <td>Rp{{ number_format($p->harga_per_kg, 0, ',', '.') }}</td>
                                <td class="fw-bold text-success">Rp{{ number_format($p->total_pendapatan, 0, ',', '.') }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $p->kualitas }}</span></td>
                                <td>
                                    @if($p->status === 'Disetujui')
                                        <span class="badge-ok">Disetujui</span>
                                    @elseif($p->status === 'Menunggu')
                                        <span class="badge-wait">Menunggu</span>
                                    @else
                                        <span class="badge-reject">{{ $p->status }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if($p->status === 'Menunggu')
                                            <form action="{{ route('panen.update', $p->id) }}" method="POST" class="m-0">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="approve_only" value="1">
                                                <button type="submit" class="btn btn-sm btn-success rounded-3 fw-bold px-2" title="Setujui Laporan Petani">
                                                    <i class="bi bi-check-lg"></i> Setujui
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" class="btn-icon-sm" title="Edit"
                                            onclick="bukaEditPanen({{ $p->id }}, '{{ $p->tanggal_panen }}', '{{ addslashes($p->nama_petani) }}', '{{ addslashes($p->nama_kebun) }}', '{{ $p->berat_kg }}', '{{ $p->harga_per_kg }}', '{{ $p->kualitas }}', '{{ $p->status }}')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('panen.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus data panen {{ $p->kode_panen }}?')" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon-sm text-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada catatan panen.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Catat Panen -->
    <div class="modal fade" id="modalTambahPanen" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('panen.store') }}" method="POST" class="modal-content border-0 rounded-4 p-2">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Catat Data Panen TBS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Panen</label>
                        <input type="date" name="tanggal_panen" value="{{ date('Y-m-d') }}" class="form-control rounded-3" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Nama Petani</label>
                            <input type="text" name="nama_petani" class="form-control rounded-3" placeholder="Budi Santoso" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Blok Kebun</label>
                            <input type="text" name="nama_kebun" class="form-control rounded-3" placeholder="Kebun Blok A" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Berat TBS (kg)</label>
                            <input type="number" step="0.1" name="berat_kg" class="form-control rounded-3" placeholder="1200" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Harga TBS / kg (Rp)</label>
                            <input type="number" name="harga_per_kg" value="2450" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Kualitas Buah</label>
                            <select name="kualitas" class="form-select rounded-3">
                                <option value="Grade A">Grade A (Optimal)</option>
                                <option value="Grade B">Grade B (Standar)</option>
                                <option value="Grade C">Grade C (Restan)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="Disetujui">Disetujui</option>
                                <option value="Menunggu">Menunggu</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3">Simpan Panen</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Panen -->
    <div class="modal fade" id="modalEditPanen" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formEditPanen" method="POST" class="modal-content border-0 rounded-4 p-2">
                @csrf
                @method('PUT')
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Edit Data Panen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Panen</label>
                        <input type="date" id="editTglPanen" name="tanggal_panen" class="form-control rounded-3" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Nama Petani</label>
                            <input type="text" id="editPetaniPanen" name="nama_petani" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Blok Kebun</label>
                            <input type="text" id="editKebunPanen" name="nama_kebun" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Berat TBS (kg)</label>
                            <input type="number" step="0.1" id="editBeratPanen" name="berat_kg" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Harga TBS / kg (Rp)</label>
                            <input type="number" id="editHargaPanen" name="harga_per_kg" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Kualitas Buah</label>
                            <select id="editKualitasPanen" name="kualitas" class="form-select rounded-3">
                                <option value="Grade A">Grade A (Optimal)</option>
                                <option value="Grade B">Grade B (Standar)</option>
                                <option value="Grade C">Grade C (Restan)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select id="editStatusPanen" name="status" class="form-select rounded-3">
                                <option value="Disetujui">Disetujui</option>
                                <option value="Menunggu">Menunggu</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3">Update Panen</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let statusPanenFilter = 'all';
        function setFilterPanen(status, btn) {
            statusPanenFilter = status;
            document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterPanen();
        }
        function filterPanen() {
            const q = document.getElementById('searchPanen').value.toLowerCase();
            document.querySelectorAll('.panen-row').forEach(row => {
                const matchStatus = statusPanenFilter === 'all' || row.dataset.status === statusPanenFilter;
                const matchText = row.dataset.search.includes(q);
                row.style.display = (matchStatus && matchText) ? '' : 'none';
            });
        }
        function bukaEditPanen(id, tgl, petani, kebun, berat, harga, kualitas, status) {
            document.getElementById('formEditPanen').action = '/panen/' + id;
            document.getElementById('editTglPanen').value = tgl;
            document.getElementById('editPetaniPanen').value = petani;
            document.getElementById('editKebunPanen').value = kebun;
            document.getElementById('editBeratPanen').value = berat;
            document.getElementById('editHargaPanen').value = harga;
            document.getElementById('editKualitasPanen').value = kualitas;
            document.getElementById('editStatusPanen').value = status;
            new bootstrap.Modal(document.getElementById('modalEditPanen')).show();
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
