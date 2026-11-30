<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SawitMentor</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
@php
    $daftarPetani = $petani ?? (class_exists(\App\Models\Petani::class) ? \App\Models\Petani::orderBy('nama')->get() : collect());
@endphp
<style>
    .sm-form-card { background:#ffffff !important; border-radius:16px !important; padding:28px !important; box-shadow:0 4px 20px rgba(15,23,42,.06) !important; border:1px solid #e2e8f0 !important; width:100% !important; box-sizing:border-box !important; font-family:'Inter',system-ui,-apple-system,sans-serif !important; }
    .sm-form-head { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:14px !important; padding-bottom:20px !important; border-bottom:1px solid #e2e8f0 !important; margin-bottom:24px !important; }
    .sm-badge { display:inline-block !important; background:#e0f2fe !important; color:#0369a1 !important; font-size:11px !important; font-weight:700 !important; padding:4px 10px !important; border-radius:6px !important; margin-bottom:6px !important; }
    .sm-title { font-size:22px !important; font-weight:700 !important; color:#0f172a !important; margin:0 0 4px 0 !important; }
    .sm-sub { font-size:13.5px !important; color:#64748b !important; margin:0 !important; }
    .sm-form-wrap { max-width:720px !important; }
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
            <span class="sm-badge">DATA MASTER &bull; KEBUN SAWIT</span>
            <h2 class="sm-title">Tambah Data Kebun</h2>
            <p class="sm-sub">Tambahkan blok lahan kebun kelapa sawit milik mitra petani</p>
        </div>
        <a href="{{ route('admin.kebun.index') }}" class="sm-btn-cancel">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.kebun.store') }}" method="POST" class="sm-form-wrap">
        @csrf
        <div class="sm-group">
            <label for="petani_id" class="sm-label">Pemilik Kebun (Mitra Petani)</label>
            <select id="petani_id" name="petani_id" class="sm-control" required>
                <option value="">-- Pilih Mitra Petani --</option>
                @foreach($daftarPetani as $p)
                    <option value="{{ $p->id }}" {{ old('petani_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm-group">
            <label for="nama_kebun" class="sm-label">Nama / Blok Kebun</label>
            <input type="text" id="nama_kebun" name="nama_kebun" class="sm-control" value="{{ old('nama_kebun') }}" placeholder="Contoh: Blok A - Kebun Kualu" required>
        </div>
        <div class="sm-group">
            <label for="lokasi" class="sm-label">Lokasi Kebun</label>
            <input type="text" id="lokasi" name="lokasi" class="sm-control" value="{{ old('lokasi') }}" placeholder="Contoh: Desa Kualu, Kampar" required>
        </div>
        <div class="sm-group">
            <label for="luas_lahan" class="sm-label">Luas Lahan (Hektar)</label>
            <input type="number" step="0.1" id="luas_lahan" name="luas_lahan" class="sm-control" value="{{ old('luas_lahan') }}" placeholder="Contoh: 2.5" required>
        </div>
        <div class="sm-group">
            <label for="tahun_tanam" class="sm-label">Tahun Tanam</label>
            <input type="number" id="tahun_tanam" name="tahun_tanam" class="sm-control" value="{{ old('tahun_tanam', date('Y')) }}" placeholder="Contoh: 2018">
        </div>
        <div class="sm-actions">
            <a href="{{ route('admin.kebun.index') }}" class="sm-btn-cancel">Batal</a>
            <button type="submit" class="sm-btn-save">Simpan Data Kebun</button>
        </div>
    </form>
</div>
</div>
</div>
</body>
</html>