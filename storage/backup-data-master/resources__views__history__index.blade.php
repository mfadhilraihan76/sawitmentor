<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Data - SawitMentor</title>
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
        .brand-box { background: transparent; border-radius: 0; padding: 8px 6px 20px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; box-shadow: none; border-bottom: 1px solid rgba(255,255,255,0.08); } .brand-box img { width: 100% !important; max-width: 215px !important; height: auto !important; filter: drop-shadow(0 3px 10px rgba(0,0,0,0.35)); } 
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
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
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
        <div class="brand-box">
            <img src="{{ asset('images/logo-sawitmentor-transparan.png') . '?v=3' }}" alt="SawitMentor" style="max-width: 100%; height: 38px; object-fit: contain;">
        </div>

        
                <a href="{{ route('profile.index') }}" class="nav-link-custom ">
            <i class="bx bx-user-circle"></i> Profile
        </a>
                <a href="{{ route('admin.dashboard') }}" class="nav-link-custom active">
            <i class="bi bi-house-door"></i> Dashboard
        </a>

        <div class="menu-label">DATA MASTER</div>

        <a href="/petani" class="nav-link-custom">
            <i class="bi bi-person"></i> Petani
        </a>
        <a href="{{ route('admin.kebun.index') }}" class="nav-link-custom">
            <i class="bi bi-diagram-3"></i> Kebun
        </a>
        <a href="{{ route('admin.panen.index') }}" class="nav-link-custom">
            <i class="bi bi-basket"></i> Panen
        </a>
        <a href="{{ route('admin.harga-tbs.index') }}" class="nav-link-custom ">
            <i class="bi bi-cash-coin"></i> Harga TBS
        </a>
<a href="{{ route('history.index') }}" class="nav-link-custom ">
            <i class="bi bi-cash-coin"></i> History
        </a>
    </aside>

    <div class="main-wrapper">
        <div class="topbar">
            <span></span>
            </span></a>
                    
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
            
<div class="w-100">
    <!-- Banner Biru Atas (Ukuran Normal Seperti Halaman Lain) -->
    <div class="rounded-4 p-4 mb-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0b3b68 0%, #0d528a 60%, #1565c0 100%);">
        <span class="badge bg-info bg-opacity-25 text-white mb-2 px-3 py-1 rounded-pill" style="font-size: 0.75rem;">RIWAYAT PENGHAPUSAN</span>
        <h3 class="fw-bold text-white mb-1">History Data Terhapus</h3>
        <p class="text-white-50 mb-0" style="font-size: 0.9rem;">Data Harga TBS, Panen, Kebun, dan Petani yang dihapus tersimpan aman di sini dan dapat dipulihkan kapan saja.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Card 1: Harga TBS -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 w-100">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center rounded-top-4">
            <h6 class="fw-bold mb-0 text-dark">Riwayat Hapus - Harga TBS</h6>
            <span class="badge bg-light text-secondary border">{{ $deletedHargaTbs->count() }} Data</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">TANGGAL BERLAKU</th>
                        <th>HARGA / KG</th>
                        <th>KETERANGAN</th>
                        <th>DIHAPUS PADA</th>
                        <th class="text-end pe-4">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deletedHargaTbs as $item)
                    <tr>
                        <td class="ps-4">{{ $item->tanggal_berlaku ?? '-' }}</td>
                        <td class="fw-bold text-dark">Rp{{ number_format($item->harga_per_kg ?? 0, 0, ',', '.') }}</td>
                        <td class="text-muted">{{ $item->keterangan ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->deleted_at->format('d M Y H:i') }}</span></td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <form action="{{ route('history.restore', ['harga-tbs', $item->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success px-3">Pulihkan</button>
                                </form>
                                <form action="{{ route('history.forceDelete', ['harga-tbs', $item->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen data ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Permanen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat Harga TBS yang dihapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Card 2: Data Panen -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 w-100">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center rounded-top-4">
            <h6 class="fw-bold mb-0 text-dark">Riwayat Hapus - Data Panen</h6>
            <span class="badge bg-light text-secondary border">{{ $deletedPanen->count() }} Data</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">TANGGAL PANEN</th>
                        <th>PETANI & KEBUN</th>
                        <th>BERAT (KG)</th>
                        <th>DIHAPUS PADA</th>
                        <th class="text-end pe-4">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deletedPanen as $item)
                    <tr>
                        <td class="ps-4">{{ $item->tanggal_panen ?? '-' }}</td>
                        <td>{{ $item->kebun->petani->nama ?? '-' }} <span class="text-muted">({{ $item->kebun->nama_kebun ?? '-' }})</span></td>
                        <td class="fw-bold">{{ number_format($item->berat_kg ?? 0, 0, ',', '.') }} kg</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->deleted_at->format('d M Y H:i') }}</span></td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <form action="{{ route('history.restore', ['panen', $item->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success px-3">Pulihkan</button>
                                </form>
                                <form action="{{ route('history.forceDelete', ['panen', $item->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen data ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Permanen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat Data Panen yang dihapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Card 3: Data Kebun (Full Width Seperti Biasa) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 w-100">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center rounded-top-4">
            <h6 class="fw-bold mb-0 text-dark">Riwayat Hapus - Kebun</h6>
            <span class="badge bg-light text-secondary border">{{ $deletedKebun->count() }} Data</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">NAMA KEBUN</th>
                        <th>PEMILIK (PETANI)</th>
                        <th>LOKASI / LUAS</th>
                        <th>DIHAPUS PADA</th>
                        <th class="text-end pe-4">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deletedKebun as $item)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $item->nama_kebun ?? '-' }}</td>
                        <td>{{ $item->petani->nama ?? '-' }}</td>
                        <td class="text-muted">{{ $item->lokasi ?? ($item->luas_hektar ? $item->luas_hektar . ' Ha' : '-') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->deleted_at->format('d M Y H:i') }}</span></td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <form action="{{ route('history.restore', ['kebun', $item->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success px-3">Pulihkan</button>
                                </form>
                                <form action="{{ route('history.forceDelete', ['kebun', $item->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen data ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Permanen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat Kebun yang dihapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Card 4: Data Petani (Full Width Seperti Biasa) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 w-100">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center rounded-top-4">
            <h6 class="fw-bold mb-0 text-dark">Riwayat Hapus - Petani</h6>
            <span class="badge bg-light text-secondary border">{{ $deletedPetani->count() }} Data</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">NAMA PETANI</th>
                        <th>NO. HP / KONTAK</th>
                        <th>ALAMAT</th>
                        <th>DIHAPUS PADA</th>
                        <th class="text-end pe-4">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deletedPetani as $item)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $item->nama ?? '-' }}</td>
                        <td>{{ $item->no_hp ?? $item->telepon ?? '-' }}</td>
                        <td class="text-muted">{{ $item->alamat ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->deleted_at->format('d M Y H:i') }}</span></td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <form action="{{ route('history.restore', ['petani', $item->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success px-3">Pulihkan</button>
                                </form>
                                <form action="{{ route('history.forceDelete', ['petani', $item->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen data ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Permanen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat Petani yang dihapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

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