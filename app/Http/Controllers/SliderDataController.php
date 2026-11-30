<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SliderDataController extends Controller
{
    private $pid;
    private $uid;
    private $kebunIds = [];

    private function kolom($tabel, array $kandidat)
    {
        if (!Schema::hasTable($tabel)) return null;
        foreach ($kandidat as $k) {
            if (Schema::hasColumn($tabel, $k)) return $k;
        }
        return null;
    }

    private function tabel(array $kandidat)
    {
        foreach ($kandidat as $t) {
            if (Schema::hasTable($t)) return $t;
        }
        return null;
    }

    private function milik($q, $t)
    {
        if (Schema::hasColumn($t, 'petani_id') && $this->pid) return $q->where('petani_id', $this->pid);
        if (Schema::hasColumn($t, 'user_id')) return $q->where('user_id', $this->uid);
        if (Schema::hasColumn($t, 'kebun_id')) return $q->whereIn('kebun_id', $this->kebunIds ?: [0]);
        return $q->whereRaw('1 = 0');
    }

    public function __invoke()
    {
        $this->uid = auth()->id();
        $out = ['kebun' => ['blok' => 0, 'luas' => 0, 'panen_total' => 0], 'panen' => ['berat' => 0, 'pendapatan' => 0, 'persen' => 0], 'aktivitas' => []];

        // id petani dari user yang login
        try {
            if (Schema::hasTable('petani')) {
                $q = DB::table('petani')->where('user_id', $this->uid);
                if (Schema::hasColumn('petani', 'deleted_at')) $q->whereNull('deleted_at');
                $this->pid = $q->value('id');
            }
        } catch (\Throwable $e) {}

        // ---- KEBUN ----
        try {
            $t = $this->tabel(['kebun', 'kebuns', 'kebun_blocks']);
            if ($t) {
                $q = $this->milik(DB::table($t), $t);
                if (Schema::hasColumn($t, 'deleted_at')) $q->whereNull('deleted_at');
                $luas = $this->kolom($t, ['luas_lahan', 'luas', 'luas_ha', 'luas_hektar']);
                $this->kebunIds = (clone $q)->pluck('id')->all();
                $out['kebun']['blok'] = count($this->kebunIds);
                $out['kebun']['luas'] = $luas ? (float) (clone $q)->sum($luas) : 0;
            }
        } catch (\Throwable $e) {}

        // ---- PANEN ----
        try {
            $t = $this->tabel(['panen_records', 'panen', 'hasil_panen', 'panens']);
            if ($t) {
                $tgl   = $this->kolom($t, ['tanggal_panen', 'tanggal', 'created_at']);
                $berat = $this->kolom($t, ['berat_kg', 'berat', 'jumlah_kg', 'total_berat']);
                $uang  = $this->kolom($t, ['total_pendapatan', 'pendapatan', 'total', 'total_harga']);
                $base = $this->milik(DB::table($t), $t);
                if (Schema::hasColumn($t, 'deleted_at')) $base->whereNull('deleted_at');
                if (Schema::hasColumn($t, 'status')) $base->where('status', 'Disetujui');

                $out['kebun']['panen_total'] = $berat ? (float) (clone $base)->sum($berat) : 0;

                if ($tgl) {
                    $bulan = function ($dt) use ($base, $tgl) {
                        return (clone $base)->whereYear($tgl, $dt->year)->whereMonth($tgl, $dt->month);
                    };
                    $now = now();
                    $lalu = now()->subMonthNoOverflow();
                    $b  = $berat ? (float) $bulan($now)->sum($berat) : 0;
                    $u  = $uang ? (float) $bulan($now)->sum($uang) : 0;
                    $bl = $berat ? (float) $bulan($lalu)->sum($berat) : 0;
                    $persen = $bl > 0 ? min(100, (int) round($b / $bl * 100)) : ($b > 0 ? 100 : 0);
                    $out['panen'] = ['berat' => $b, 'pendapatan' => $u, 'persen' => $persen];
                }
            }
        } catch (\Throwable $e) {}

        // ---- PERAWATAN ----
        try {
            $t = $this->tabel(['perawatan', 'perawatans', 'jadwal_perawatan', 'perawatan_records', 'kegiatan']);
            if ($t) {
                $nama = $this->kolom($t, ['jenis_perawatan', 'jenis', 'kegiatan', 'nama', 'judul']);
                $tgl  = $this->kolom($t, ['tanggal', 'tanggal_perawatan', 'jadwal', 'tanggal_jadwal']);
                $st   = $this->kolom($t, ['status']);
                if ($nama) {
                    $q = $this->milik(DB::table($t), $t);
                    if (Schema::hasColumn($t, 'deleted_at')) $q->whereNull('deleted_at');
                    if ($st) $q->whereRaw("LOWER(`$st`) NOT IN ('selesai','dibatalkan')");
                    if ($tgl) $q->whereDate($tgl, '>=', now()->toDateString())->orderBy($tgl);
                    foreach ($q->limit(3)->get() as $r) {
                        $label = $r->$nama;
                        if ($tgl && !empty($r->$tgl)) $label .= ' (' . \Carbon\Carbon::parse($r->$tgl)->format('d/m') . ')';
                        $out['aktivitas'][] = $label;
                    }
                }
            }
        } catch (\Throwable $e) {}

        return response()->json($out);
    }
}