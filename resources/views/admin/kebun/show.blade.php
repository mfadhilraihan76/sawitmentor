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
    .sm-detail-card { background:#ffffff !important; border-radius:16px !important; padding:28px !important; box-shadow:0 4px 20px rgba(15,23,42,.06) !important; border:1px solid #e2e8f0 !important; width:100% !important; box-sizing:border-box !important; font-family:'Inter',system-ui,-apple-system,sans-serif !important; }
    .sm-detail-head { display:flex !important; justify-content:space-between !important; align-items:center !important; flex-wrap:wrap !important; gap:14px !important; padding-bottom:20px !important; border-bottom:1px solid #e2e8f0 !important; margin-bottom:24px !important; }
    .sm-btn-back { background:#f1f5f9 !important; color:#334155 !important; padding:9px 16px !important; border-radius:8px !important; font-weight:600 !important; font-size:13.5px !important; text-decoration:none !important; border:1px solid #cbd5e1 !important; }
    .sm-btn-edit { background:#0284c7 !important; color:#ffffff !important; padding:9px 16px !important; border-radius:8px !important; font-weight:600 !important; font-size:13.5px !important; text-decoration:none !important; }
    .sm-info-grid { display:grid !important; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)) !important; gap:16px !important; }
    .sm-info-item { background:#f8fafc !important; border:1px solid #e2e8f0 !important; border-radius:10px !important; padding:14px 16px !important; }
    .sm-info-label { font-size:12px !important; font-weight:600 !important; color:#64748b !important; margin-bottom:4px !important; }
    .sm-info-val { font-size:15px !important; font-weight:700 !important; color:#0f172a !important; }
</style>

<div class="sm-detail-card">
    <div class="sm-detail-head">
        <div>
            <h2 style="font-size:22px;font-weight:700;color:#0f172a;margin:0 0 4px;">Detail Blok Kebun</h2>
            <p style="font-size:13.5px;color:#64748b;margin:0;">Informasi spesifikasi lahan dan pemilik kebun sawit</p>
        </div>
        <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.kebun.index') }}" class="sm-btn-back">&larr; Kembali</a>
            <a href="{{ route('admin.kebun.edit', $kebun->id) }}" class="sm-btn-edit">Edit Kebun</a>
        </div>
    </div>
    <div class="sm-info-grid">
        <div class="sm-info-item">
            <div class="sm-info-label">Nama / Blok Kebun</div>
            <div class="sm-info-val">{{ $kebun->nama_kebun ?? $kebun->nama ?? '-' }}</div>
        </div>
        <div class="sm-info-item">
            <div class="sm-info-label">Pemilik (Petani)</div>
            <div class="sm-info-val">{{ (is_object($kebun) && method_exists($kebun, 'petani') && $kebun->petani) ? $kebun->petani->nama : ($kebun->nama_petani ?? (!empty($kebun->petani_id) ? (\App\Models\Petani::where('id', $kebun->petani_id)->value('nama') ?? '-') : '-')) }}</div>
        </div>
        <div class="sm-info-item">
            <div class="sm-info-label">Lokasi Lahan</div>
            <div class="sm-info-val">{{ $kebun->lokasi ?? $kebun->alamat ?? '-' }}</div>
        </div>
        <div class="sm-info-item">
            <div class="sm-info-label">Luas Lahan</div>
            <div class="sm-info-val">{{ number_format((float)($kebun->luas_lahan ?? 0), 1) }} Ha</div>
        </div>
        <div class="sm-info-item">
            <div class="sm-info-label">Tahun Tanam</div>
            <div class="sm-info-val">{{ $kebun->tahun_tanam ?? '-' }}</div>
        </div>
    </div>
</div>
</div>
</div>
</body>
</html>