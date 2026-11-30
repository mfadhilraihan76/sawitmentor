<<<<<<< HEAD
@extends('layouts.petani-panel')
@section('title', 'Harga TBS')
@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0">Harga TBS</h4>
            <small class="text-muted">Harga per kg untuk setiap periode. Dipakai untuk menghitung pendapatan panen.</small>
        </div>
        <a href="{{ route('harga-tbs.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Harga</a>
    </div>
    @include('partials.flash')
    <div class="card shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Periode Mulai</th><th>Periode Selesai</th><th class="text-end">Harga/kg</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
            @forelse ($harga as $h)
                <tr>
                    <td>{{ $h->periode_mulai->format('d/m/Y') }}</td>
                    <td>{{ $h->periode_selesai->format('d/m/Y') }}</td>
                    <td class="text-end fw-semibold">Rp{{ number_format($h->harga_per_kg, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('harga-tbs.edit', $h) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('harga-tbs.destroy', $h) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus harga ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data harga TBS.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $harga->links() }}</div>
</div>
@endsection
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Harga TBS - SawitMentor</title>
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

        /* Hero Banner Navy seperti Dashboard */
        .hero-tbs {
            background: linear-gradient(125deg, #07192d 0%, #0c2d52 60%, #0284c7 100%);
            border-radius: 22px; padding: 28px 32px; color: #ffffff;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
            gap: 20px; margin-bottom: 22px; box-shadow: 0 10px 28px rgba(7, 25, 45, 0.16);
        }
        .hero-tag {
            display: inline-flex; align-items: center; gap: 6px; background: rgba(56, 189, 248, 0.18);
            color: #7dd3fc; font-size: 11px; font-weight: 800; padding: 5px 12px; border-radius: 999px; margin-bottom: 10px;
        }
        .hero-title { font-size: 26px; font-weight: 800; margin: 0 0 6px; letter-spacing: -0.5px; }
        .hero-desc { font-size: 13.5px; color: #cbd5e1; margin: 0; max-width: 500px; line-height: 1.5; }
        .price-glass {
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px); border-radius: 18px; padding: 18px 24px; min-width: 245px;
        }
        .btn-tambah {
            background: #38bdf8; border: none; color: #07192d; font-weight: 800; font-size: 13px;
            padding: 10px 20px; border-radius: 12px; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-tambah:hover { background: #7dd3fc; color: #07192d; }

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

        .table-card {
            background: #ffffff; border-radius: 20px; padding: 22px 24px; border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02); margin-top: 22px;
        }
        .table thead th {
            background: #f8fafc; color: #64748b; font-size: 11.5px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e2e8f0; padding: 13px 14px;
        }
        .table tbody td { padding: 14px; vertical-align: middle; font-size: 13.5px; border-bottom: 1px solid #f1f5f9; }
        .badge-aktif { background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; padding: 5px 11px; border-radius: 999px; }
        .badge-riwayat { background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 700; padding: 5px 11px; border-radius: 999px; }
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
        <a href="/panen" class="nav-link-custom">
            <i class="bi bi-basket"></i> Panen
        </a>
        <a href="/harga-tbs" class="nav-link-custom active">
            <i class="bi bi-cash-coin"></i> Harga TBS
        </a>
<a href="{{ route('history.index') }}" class="nav-link-custom ">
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

        <!-- Hero Card Harga TBS -->
        <div class="hero-tbs">
            <div>
                <div class="hero-tag"><i class="bi bi-graph-up-arrow"></i> INDEKS HARGA PABRIK</div>
                <h1 class="hero-title">Data Harga TBS</h1>
                <p class="hero-desc mb-3">Tetapkan tarif pembelian Tandan Buah Segar (TBS) per kilogram sebagai acuan perhitungan otomatis pendapatan petani.</p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahHarga">
                        <i class="bi bi-plus-lg"></i> Update Harga TBS
                    </button>
                    <button type="button" class="btn btn-outline-light rounded-3 fw-semibold" style="font-size:13px;" onclick="window.print()">
                        <i class="bi bi-download me-1"></i> Ekspor
                    </button>
                </div>
            </div>
            <div class="price-glass">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span style="font-size:11px; letter-spacing:0.06em; color:#7dd3fc; font-weight:700;">HARGA TBS HARI INI</span>
                    <span class="badge bg-success rounded-pill" style="font-size:10px;">Berlaku</span>
                </div>
                <div style="font-size:32px; font-weight:800; line-height:1.15;">Rp{{ number_format($hargaAktif, 0, ',', '.') }}</div>
                <div style="font-size:12px; color:#cbd5e1; margin-top:4px;">Satuan per kilogram (TBS)</div>
            </div>
        </div>

        <!-- 4 Summary Cards -->
        <div class="row g-3">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dcfce7; color:#16a34a;"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <div class="stat-label">Tarif Aktif</div>
                        <div class="stat-val">Rp{{ number_format($hargaAktif, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;"><i class="bi bi-arrow-up-right"></i></div>
                    <div>
                        <div class="stat-label">Perubahan Terakhir</div>
                        <div class="stat-val {{ $selisihAktif >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $selisihAktif >= 0 ? '+' : '' }}Rp{{ number_format($selisihAktif, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7; color:#d97706;"><i class="bi bi-trophy"></i></div>
                    <div>
                        <div class="stat-label">Harga Tertinggi</div>
                        <div class="stat-val">Rp{{ number_format($hargaTertinggi, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#ede9fe; color:#4f46e5;"><i class="bi bi-calculator"></i></div>
                    <div>
                        <div class="stat-label">Rata-rata Tarif</div>
                        <div class="stat-val">Rp{{ number_format($rataRata, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Harga TBS -->
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0" style="font-size:16px;">Riwayat Penetapan Harga TBS</h5>
                <span class="text-muted" style="font-size:12px;">Tarif berstatus <strong>Aktif</strong> tampil di Dashboard & halaman Petani</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal Berlaku</th>
                            <th>Harga / kg</th>
                            <th>Selisih</th>
                            <th>Kategori Umur Sawit</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hargas as $h)
                            <tr>
                                <td class="fw-bold">{{ \Carbon\Carbon::parse($h->tanggal_berlaku)->format('d M Y') }}</td>
                                <td class="fw-bold text-dark" style="font-size:15px;">Rp{{ number_format($h->harga_per_kg, 0, ',', '.') }}</td>
                                <td>
                                    @if($h->selisih > 0)
                                        <span class="text-success fw-bold">+Rp{{ number_format($h->selisih, 0, ',', '.') }}</span>
                                    @elseif($h->selisih < 0)
                                        <span class="text-danger fw-bold">-Rp{{ number_format(abs($h->selisih), 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">Rp0</span>
                                    @endif
                                </td>
                                <td>{{ $h->kategori_umur }}</td>
                                <td class="text-muted">{{ $h->keterangan }}</td>
                                <td>
                                    @if($h->status === 'Aktif')
                                        <span class="badge-aktif">Aktif</span>
                                    @else
                                        <span class="badge-riwayat">Riwayat</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if($h->status !== 'Aktif')
                                            <form action="{{ route('harga-tbs.update', $h->id) }}" method="POST" class="m-0">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="set_active" value="1">
                                                <button type="submit" class="btn btn-sm btn-outline-success rounded-3 fw-bold px-2" title="Jadikan Harga Aktif">
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" class="btn-icon-sm" title="Edit"
                                            onclick="bukaEditHarga({{ $h->id }}, '{{ $h->tanggal_berlaku }}', '{{ $h->harga_per_kg }}', '{{ addslashes($h->kategori_umur) }}', '{{ addslashes($h->keterangan) }}', '{{ $h->status }}')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('harga-tbs.destroy', $h->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat harga ini?')" class="m-0">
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
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data harga TBS.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Update Harga TBS -->
    <div class="modal fade" id="modalTambahHarga" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('harga-tbs.store') }}" method="POST" class="modal-content border-0 rounded-4 p-2">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Update Harga TBS Terbaru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tanggal Berlaku</label>
                            <input type="date" name="tanggal_berlaku" value="{{ date('Y-m-d') }}" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Harga / kg (Rp)</label>
                            <input type="number" name="harga_per_kg" placeholder="2500" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori Umur Tanaman</label>
                        <select name="kategori_umur" class="form-select rounded-3">
                            <option value="Umur 10 - 20 Tahun (Optimal)">Umur 10 - 20 Tahun (Optimal)</option>
                            <option value="Umur 6 - 9 Tahun (Muda)">Umur 6 - 9 Tahun (Muda)</option>
                            <option value="Umur 3 - 5 Tahun (Pemula)">Umur 3 - 5 Tahun (Pemula)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" placeholder="Contoh: Penetapan harga pabrik minggu ke-4" class="form-control rounded-3">
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Status Tarif</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="Aktif">Aktif (Langsung Berlaku Hari Ini)</option>
                            <option value="Riwayat">Simpan sebagai Riwayat</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3">Simpan Tarif TBS</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Harga TBS -->
    <div class="modal fade" id="modalEditHarga" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formEditHarga" method="POST" class="modal-content border-0 rounded-4 p-2">
                @csrf
                @method('PUT')
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Edit Tarif Harga TBS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tanggal Berlaku</label>
                            <input type="date" id="editTglHarga" name="tanggal_berlaku" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Harga / kg (Rp)</label>
                            <input type="number" id="editNilaiHarga" name="harga_per_kg" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori Umur Tanaman</label>
                        <input type="text" id="editKategoriHarga" name="kategori_umur" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" id="editKetHarga" name="keterangan" class="form-control rounded-3">
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Status Tarif</label>
                        <select id="editStatusHarga" name="status" class="form-select rounded-3">
                            <option value="Aktif">Aktif</option>
                            <option value="Riwayat">Riwayat</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3">Update Harga</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bukaEditHarga(id, tgl, harga, kategori, ket, status) {
            document.getElementById('formEditHarga').action = '/harga-tbs/' + id;
            document.getElementById('editTglHarga').value = tgl;
            document.getElementById('editNilaiHarga').value = harga;
            document.getElementById('editKategoriHarga').value = kategori;
            document.getElementById('editKetHarga').value = ket;
            document.getElementById('editStatusHarga').value = status;
            new bootstrap.Modal(document.getElementById('modalEditHarga')).show();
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
