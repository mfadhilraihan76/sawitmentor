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
    .sm-detail-title { font-size:22px !important; font-weight:700 !important; color:#0f172a !important; margin:0 0 4px 0 !important; }
    .sm-detail-sub { font-size:13.5px !important; color:#64748b !important; margin:0 !important; }
    .sm-btn-back { background:#f1f5f9 !important; color:#334155 !important; padding:9px 16px !important; border-radius:8px !important; font-weight:600 !important; font-size:13.5px !important; text-decoration:none !important; border:1px solid #cbd5e1 !important; }
    .sm-btn-back:hover { background:#e2e8f0 !important; }
    .sm-btn-edit { background:#0284c7 !important; color:#ffffff !important; padding:9px 16px !important; border-radius:8px !important; font-weight:600 !important; font-size:13.5px !important; text-decoration:none !important; }
    .sm-btn-edit:hover { background:#0369a1 !important; }
    .sm-profile-box { display:flex !important; align-items:center !important; gap:18px !important; margin-bottom:24px !important; }
    .sm-big-avatar { width:64px !important; height:64px !important; border-radius:50% !important; background:#e0f2fe !important; color:#0369a1 !important; display:flex !important; align-items:center !important; justify-content:center !important; font-size:24px !important; font-weight:700 !important; overflow:hidden !important; flex-shrink:0 !important; }
    .sm-big-avatar img { width:100% !important; height:100% !important; object-fit:cover !important; }
    .sm-info-grid { display:grid !important; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)) !important; gap:16px !important; margin-bottom:28px !important; }
    .sm-info-item { background:#f8fafc !important; border:1px solid #e2e8f0 !important; border-radius:10px !important; padding:14px 16px !important; }
    .sm-info-label { font-size:12px !important; font-weight:600 !important; color:#64748b !important; margin-bottom:4px !important; }
    .sm-info-val { font-size:14.5px !important; font-weight:700 !important; color:#0f172a !important; }
    .sm-sub-title { font-size:16px !important; font-weight:700 !important; color:#0f172a !important; margin:0 0 12px 0 !important; }
    .sm-table { width:100% !important; border-collapse:collapse !important; font-size:13.5px !important; border:1px solid #e2e8f0 !important; }
    .sm-table th { background:#f8fafc !important; color:#334155 !important; font-weight:700 !important; padding:12px 14px !important; border-bottom:1px solid #e2e8f0 !important; text-align:left !important; }
    .sm-table td { padding:12px 14px !important; border-bottom:1px solid #f1f5f9 !important; color:#1e293b !important; }
</style>

<div class="sm-detail-card">
    @php
        $kodePetani = $petani->kode_petani ?? ('SM-' . str_pad($petani->id, 3, '0', STR_PAD_LEFT));
        $status = strtolower($petani->status ?? 'aktif');
        $daftarKebun = method_exists($petani, 'kebun') ? $petani->kebun()->get() : collect();
    @endphp

    <div class="sm-detail-head">
        <div>
            <h2 class="sm-detail-title">Detail Mitra Petani</h2>
            <p class="sm-detail-sub">Informasi profil lengkap dan daftar blok kebun kelapa sawit</p>
        </div>
        <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.petani.index') }}" class="sm-btn-back">&larr; Kembali</a>
            <a href="{{ Route::has('admin.petani.edit') ? route('admin.petani.edit', $petani->id) : route('petani.edit', $petani->id) }}" class="sm-btn-edit">Edit Data</a>
        </div>
    </div>

    <div class="sm-profile-box">
        <div class="sm-big-avatar">
            @if(!empty($petani->foto))
                <img src="{{ asset('storage/' . $petani->foto) }}" alt="{{ $petani->nama }}">
            @else
                {{ strtoupper(substr($petani->nama ?? 'P', 0, 1)) }}
            @endif
        </div>
        <div>
            <div style="font-size:19px;font-weight:700;color:#0f172a;margin-bottom:4px;">{{ $petani->nama }}</div>
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="font-size:13px;font-weight:600;color:#475569;">{{ $kodePetani }}</span>
                @if($status === 'nonaktif' || $status === 'tidak aktif')
                    <span style="background:#fee2e2;color:#b91c1c;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:700;">Tidak Aktif</span>
                @elseif($status === 'pending')
                    <span style="background:#fef3c7;color:#b45309;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:700;">Pending</span>
                @else
                    <span style="background:#dcfce7;color:#15803d;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:700;">Aktif</span>
                @endif
            </div>
        </div>
    </div>

    <div class="sm-info-grid">
        <div class="sm-info-item">
            <div class="sm-info-label">Nomor HP / WhatsApp</div>
            <div class="sm-info-val">{{ $petani->no_hp ?? '-' }}</div>
        </div>
        <div class="sm-info-item">
            <div class="sm-info-label">Alamat &amp; Wilayah</div>
            <div class="sm-info-val">{{ $petani->alamat ?? '-' }}</div>
        </div>
        <div class="sm-info-item">
            <div class="sm-info-label">Total Kebun Terdaftar</div>
            <div class="sm-info-val">{{ $daftarKebun->count() }} Kebun ({{ number_format((float)$daftarKebun->sum('luas_lahan'), 1) }} Ha)</div>
        </div>
        <div class="sm-info-item">
            <div class="sm-info-label">Tanggal Bergabung</div>
            <div class="sm-info-val">{{ $petani->created_at ? $petani->created_at->format('d M Y') : '-' }}</div>
        </div>
    </div>

    <h3 class="sm-sub-title">Daftar Kebun Milik {{ $petani->nama }}</h3>
    <div style="overflow-x:auto;border-radius:10px;border:1px solid #e2e8f0;">
        <table class="sm-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama / Blok Kebun</th>
                    <th>Lokasi</th>
                    <th>Luas Lahan</th>
                    <th>Tahun Tanam</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarKebun as $idx => $kb)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td style="font-weight:600;">{{ $kb->nama_kebun ?? $kb->nama ?? ('Blok #' . $kb->id) }}</td>
                        <td>{{ $kb->lokasi ?? $kb->alamat ?? '-' }}</td>
                        <td>{{ number_format((float)($kb->luas_lahan ?? 0), 1) }} Ha</td>
                        <td>{{ $kb->tahun_tanam ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:20px;color:#64748b;">Petani ini belum memiliki data kebun terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
</body>
</html>