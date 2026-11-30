<<<<<<< HEAD
@extends('layouts.petani-panel')
@section('title', 'Manajemen Petani')
@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0">Manajemen Petani</h4>
            <small class="text-muted">Kelola data petani yang terdaftar.</small>
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Petani - SawitMentor</title>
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
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.25); text-decoration: none;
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

        .table-card {
            background: #ffffff; border-radius: 20px; padding: 22px 24px; border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
        }
        .table thead th {
            background: #f8fafc; color: #64748b; font-size: 11.5px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e2e8f0; padding: 13px 14px;
        }
        .table tbody td { padding: 14px; vertical-align: middle; font-size: 13.5px; border-bottom: 1px solid #f1f5f9; }
        .petani-avatar {
            width: 38px; height: 38px; border-radius: 11px; background: #e0f2fe; color: #0284c7;
            display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;
        }
        .badge-aktif { background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; padding: 5px 11px; border-radius: 999px; }
        .btn-icon-sm {
            width: 34px; height: 34px; border-radius: 9px; border: 1px solid #e2e8f0;
            background: #ffffff; color: #475569; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;
        }
        .btn-icon-sm:hover { background: #f1f5f9; color: #0284c7; }
    </style>
</head>
<body>
    @php
        $listPetani = $petanis ?? $petani ?? $users ?? $data ?? collect();
        if ($listPetani instanceof \Illuminate\Pagination\AbstractPaginator) {
            $itemsPetani = $listPetani->items();
        } else {
            $itemsPetani = is_iterable($listPetani) ? collect($listPetani) : collect();
        }
        $jumlahPetani = count($itemsPetani);
    @endphp

    <aside class="sidebar">
        <div class="brand-box" style="padding: 10px 12px; justify-content: center;">
            <img src="{{ asset('images/logo-sawitmentor.png') }}" alt="SawitMentor" style="max-width: 100%; height: 38px; object-fit: contain;">
        </div>

        
                <a href="{{ route('admin.dashboard') }}" class="nav-link-custom">
            <i class="bi bi-house-door"></i> Dashboard
        </a>

        <div class="menu-label">DATA MASTER</div>

        <a href="/petani" class="nav-link-custom active">
            <i class="bi bi-person-fill"></i> Petani
        </a>
        <a href="/kebun" class="nav-link-custom">
            <i class="bi bi-diagram-3"></i> Kebun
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
                <div class="hero-tag"><i class="bi bi-people"></i> KEMITRAAN PETANI SAWIT</div>
                <h1 class="hero-title">Data Master Petani</h1>
                <p class="hero-desc">Kelola profil petani mitra, kontak aktif, alamat lahan, dan status keanggotaan kemitraan kelapa sawit.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn-ekspor" onclick="window.print()">
                    <i class="bi bi-download"></i> Ekspor
                </button>
                @if(Route::has('petani.create'))
                    <a href="{{ route('petani.create') }}" class="btn-tambah">
                        <i class="bi bi-plus-lg"></i> Tambah Petani
                    </a>
                @else
                    <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahPetani">
                        <i class="bi bi-plus-lg"></i> Tambah Petani
                    </button>
                @endif
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="stat-label">Total Petani Terdaftar</div>
                        <div class="stat-val">{{ $jumlahPetani }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dcfce7; color:#16a34a;"><i class="bi bi-person-check"></i></div>
                    <div>
                        <div class="stat-label">Petani Mitra Aktif</div>
                        <div class="stat-val">{{ $jumlahPetani }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7; color:#d97706;"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <div class="stat-label">Wilayah Kemitraan</div>
                        <div class="stat-val">Riau & Sekitarnya</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="search-box">
                <i class="bi bi-search text-muted"></i>
                <input type="text" id="searchPetani" placeholder="Cari nama petani, no HP, atau alamat..." onkeyup="filterPetani()">
            </div>
        </div>

        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0" style="font-size:16px;">Daftar Petani Mitra</h5>
                <span class="text-muted" style="font-size:12px;">Menampilkan {{ $jumlahPetani }} data petani</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Petani</th>
                            <th>No HP / Kontak</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($itemsPetani as $index => $pt)
                            @php
                                $namaPt = $pt->nama ?? $pt->name ?? $pt->nama_petani ?? 'Petani';
                                $hpPt = $pt->no_hp ?? $pt->telepon ?? $pt->phone ?? '-';
                                $alamatPt = $pt->alamat ?? $pt->address ?? '-';
                            @endphp
                            <tr class="petani-row" data-search="{{ strtolower($namaPt . ' ' . $hpPt . ' ' . $alamatPt) }}">
                                <td class="fw-bold text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="petani-avatar">{{ strtoupper(substr($namaPt, 0, 1)) }}</div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $namaPt }}</div>
                                            <small class="text-muted">{{ $pt->email ?? 'Mitra SawitMentor' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold">{{ $hpPt }}</td>
                                <td class="text-muted">{{ $alamatPt }}</td>
                                <td><span class="badge-aktif">Aktif</span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if(isset($pt->id) && Route::has('petani.edit'))
                                            <a href="{{ route('petani.edit', $pt->id) }}" class="btn-icon-sm" title="Edit Petani">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                        @if(isset($pt->id) && Route::has('petani.destroy'))
                                            <form action="{{ route('petani.destroy', $pt->id) }}" method="POST" onsubmit="return confirm('Hapus data petani {{ addslashes($namaPt) }}?')" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon-sm text-danger" title="Hapus Petani">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data petani yang tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
>>>>>>> origin/bagian-admin
        </div>
        <a href="{{ route('petani.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Petani</a>
    </div>
<<<<<<< HEAD
    @include('partials.flash')
    <form method="GET" action="{{ route('petani.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari nama petani...">
        <button class="btn btn-dark">Cari</button>
        @if (request('q'))<a href="{{ route('petani.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
    </form>
    <div class="card shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>No</th><th>Nama</th><th>No HP</th><th>Alamat</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
            @forelse ($petani as $i => $p)
                <tr>
                    <td>{{ $petani->firstItem() + $i }}</td>
                    <td class="fw-semibold">{{ $p->nama }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td class="text-center">
                        <a href="{{ route('petani.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('petani.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data petani.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $petani->links() }}</div>
</div>
@endsection
=======

    <!-- Modal Tambah Petani (Fallback jika route petani.store dipakai) -->
    <div class="modal fade" id="modalTambahPetani" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ Route::has('petani.store') ? route('petani.store') : '/petani' }}" method="POST" class="modal-content border-0 rounded-4 p-2">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Tambah Petani Mitra</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap Petani</label>
                        <input type="text" name="nama" class="form-control rounded-3" placeholder="Masukkan nama petani" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control rounded-3" placeholder="0812xxxxxxxx" required>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2" class="form-control rounded-3" placeholder="Desa / Kecamatan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3">Simpan Petani</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterPetani() {
            const q = document.getElementById('searchPetani').value.toLowerCase();
            document.querySelectorAll('.petani-row').forEach(row => {
                row.style.display = row.dataset.search.includes(q) ? '' : 'none';
            });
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
