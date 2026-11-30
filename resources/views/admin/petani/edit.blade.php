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
    .sm-edit-card { background:#ffffff !important; border-radius:16px !important; padding:28px !important; box-shadow:0 4px 20px rgba(15,23,42,.06) !important; border:1px solid #e2e8f0 !important; width:100% !important; box-sizing:border-box !important; font-family:'Inter',system-ui,-apple-system,sans-serif !important; }
    .sm-edit-head { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:14px !important; padding-bottom:20px !important; border-bottom:1px solid #e2e8f0 !important; margin-bottom:24px !important; }
    .sm-edit-badge { display:inline-block !important; background:#e0f2fe !important; color:#0369a1 !important; font-size:11px !important; font-weight:700 !important; padding:4px 10px !important; border-radius:6px !important; letter-spacing:.04em !important; margin-bottom:6px !important; }
    .sm-edit-title { font-size:22px !important; font-weight:700 !important; color:#0f172a !important; margin:0 0 4px 0 !important; }
    .sm-edit-sub { font-size:13.5px !important; color:#64748b !important; margin:0 !important; }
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

<div class="sm-edit-card">
    @php
        $kodePetani = $petani->kode_petani ?? ('SM-' . str_pad($petani->id, 3, '0', STR_PAD_LEFT));
        $updateUrl = Route::has('admin.petani.update') ? route('admin.petani.update', $petani->id) : route('petani.update', $petani->id);
        $backUrl = Route::has('admin.petani.index') ? route('admin.petani.index') : route('petani.index');
    @endphp

    <div class="sm-edit-head">
        <div>
            <span class="sm-edit-badge">DATA MASTER &bull; {{ $kodePetani }}</span>
            <h2 class="sm-edit-title">Edit Data Petani</h2>
            <p class="sm-edit-sub">Perbarui informasi identitas dan kontak mitra petani kelapa sawit</p>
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

    <form action="{{ $updateUrl }}" method="POST" class="sm-form-wrap">
        @csrf
        @method('PUT')

        <div class="sm-form-group">
            <label for="nama" class="sm-label">Nama Lengkap Petani</label>
            <input type="text" id="nama" name="nama" class="sm-control" value="{{ old('nama', $petani->nama) }}" required>
            @error('nama') <div class="sm-error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="sm-form-group">
            <label for="no_hp" class="sm-label">No HP / WhatsApp</label>
            <input type="text" id="no_hp" name="no_hp" class="sm-control" value="{{ old('no_hp', $petani->no_hp) }}" placeholder="Contoh: 081234567890">
            @error('no_hp') <div class="sm-error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="sm-form-group">
            <label for="alamat" class="sm-label">Alamat &amp; Wilayah</label>
            <textarea id="alamat" name="alamat" class="sm-control" placeholder="Masukkan alamat lengkap desa/kecamatan/kabupaten...">{{ old('alamat', $petani->alamat) }}</textarea>
            @error('alamat') <div class="sm-error-msg">{{ $message }}</div> @enderror
        </div>

        @if(\Schema::hasColumn('petani', 'status'))
        <div class="sm-form-group">
            <label for="status" class="sm-label">Status Kemitraan</label>
            <select id="status" name="status" class="sm-control">
                @php $currStatus = strtolower(old('status', $petani->status ?? 'aktif')); @endphp
                <option value="aktif" {{ $currStatus === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ ($currStatus === 'nonaktif' || $currStatus === 'tidak aktif') ? 'selected' : '' }}>Tidak Aktif</option>
                <option value="pending" {{ $currStatus === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
        </div>
        @endif

        <div class="sm-form-actions">
            <a href="{{ $backUrl }}" class="sm-btn-cancel">Batal</a>
            <button type="submit" class="sm-btn-save">Simpan Perubahan</button>
        </div>
    </form>
</div>
</div>
</div>
</body>
</html>