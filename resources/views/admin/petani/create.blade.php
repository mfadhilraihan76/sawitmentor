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
    .sm-create-card { background:#ffffff !important; border-radius:16px !important; padding:28px !important; box-shadow:0 4px 20px rgba(15,23,42,.06) !important; border:1px solid #e2e8f0 !important; width:100% !important; box-sizing:border-box !important; font-family:'Inter',system-ui,-apple-system,sans-serif !important; }
    .sm-create-head { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:14px !important; padding-bottom:20px !important; border-bottom:1px solid #e2e8f0 !important; margin-bottom:24px !important; }
    .sm-create-badge { display:inline-block !important; background:#e0f2fe !important; color:#0369a1 !important; font-size:11px !important; font-weight:700 !important; padding:4px 10px !important; border-radius:6px !important; letter-spacing:.04em !important; margin-bottom:6px !important; }
    .sm-create-title { font-size:22px !important; font-weight:700 !important; color:#0f172a !important; margin:0 0 4px 0 !important; }
    .sm-create-sub { font-size:13.5px !important; color:#64748b !important; margin:0 !important; }
    .sm-form-wrap { max-width:720px !important; }
    .sm-form-group { margin-bottom:18px !important; }
    .sm-label { display:block !important; font-size:13px !important; font-weight:600 !important; color:#1e293b !important; margin-bottom:7px !important; }
    .sm-control { width:100% !important; padding:11px 14px !important; border:1px solid #cbd5e1 !important; border-radius:10px !important; font-size:14px !important; color:#0f172a !important; background:#f8fafc !important; box-sizing:border-box !important; transition:all .15s ease !important; outline:none !important; font-family:inherit !important; }
    .sm-control:focus { background:#ffffff !important; border-color:#0284c7 !important; box-shadow:0 0 0 3px rgba(2,132,199,.14) !important; }
    textarea.sm-control { min-height:110px !important; resize:vertical !important; }
    .sm-error-msg { color:#dc2626 !important; font-size:12px !important; margin-top:5px !important; font-weight:500 !important; }
    .sm-form-actions { display:flex !important; justify-content:space-between !important; align-items:center !important; gap:12px !important; padding-top:18px !important; margin-top:24px !important; border-top:1px solid #e2e8f0 !important; }
    .sm-btn-cancel { background:#f1f5f9 !important; color:#334155 !important; padding:10px 20px !important; border-radius:10px !important; font-weight:600 !important; font-size:13.5px !important; text-decoration:none !important; border:1px solid #cbd5e1 !important; display:inline-flex !important; align-items:center !important; gap:6px !important; }
    .sm-btn-cancel:hover { background:#e2e8f0 !important; color:#0f172a !important; }
    .sm-btn-save { background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important; color:#ffffff !important; padding:10px 24px !important; border-radius:10px !important; font-weight:600 !important; font-size:13.5px !important; border:none !important; cursor:pointer !important; box-shadow:0 4px 12px rgba(2,132,199,.25) !important; }
    .sm-btn-save:hover { background:linear-gradient(135deg, #0369a1 0%, #075985 100%) !important; }
</style>

<div class="sm-create-card">
    @php
        $storeUrl = Route::has('admin.petani.store') ? route('admin.petani.store') : route('petani.store');
        $backUrl = Route::has('admin.petani.index') ? route('admin.petani.index') : route('petani.index');
    @endphp

    <div class="sm-create-head">
        <div>
            <span class="sm-create-badge">DATA MASTER &bull; REGISTRASI MITRA</span>
            <h2 class="sm-create-title">Tambah Petani Baru</h2>
            <p class="sm-create-sub">Daftarkan data mitra petani kelapa sawit baru ke dalam sistem</p>
        </div>
        <a href="{{ $backUrl }}" class="sm-btn-cancel">&larr; Kembali ke Daftar</a>
    </div>

    @if ($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:13px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $storeUrl }}" method="POST" class="sm-form-wrap">
        @csrf

        <div class="sm-form-group">
            <label for="nama" class="sm-label">Nama Lengkap Petani</label>
            <input type="text" id="nama" name="nama" class="sm-control" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap petani..." required>
            @error('nama') <div class="sm-error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="sm-form-group">
            <label for="no_hp" class="sm-label">No HP / WhatsApp</label>
            <input type="text" id="no_hp" name="no_hp" class="sm-control" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890">
            @error('no_hp') <div class="sm-error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="sm-form-group">
            <label for="alamat" class="sm-label">Alamat &amp; Wilayah</label>
            <textarea id="alamat" name="alamat" class="sm-control" placeholder="Masukkan alamat lengkap desa/kecamatan/kabupaten...">{{ old('alamat') }}</textarea>
            @error('alamat') <div class="sm-error-msg">{{ $message }}</div> @enderror
        </div>

        @if(\Schema::hasColumn('petani', 'status'))
        <div class="sm-form-group">
            <label for="status" class="sm-label">Status Kemitraan</label>
            <select id="status" name="status" class="sm-control">
                @php $currStatus = strtolower(old('status', 'aktif')); @endphp
                <option value="aktif" {{ $currStatus === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ ($currStatus === 'nonaktif' || $currStatus === 'tidak aktif') ? 'selected' : '' }}>Tidak Aktif</option>
                <option value="pending" {{ $currStatus === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
        </div>
        @endif

        <div class="sm-form-actions">
            <a href="{{ $backUrl }}" class="sm-btn-cancel">Batal</a>
            <button type="submit" class="sm-btn-save">Simpan Data Petani</button>
        </div>
    </form>
</div>
</div>
</div>
</body>
</html>