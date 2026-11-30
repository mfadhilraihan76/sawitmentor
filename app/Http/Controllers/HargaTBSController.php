<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class HargaTbsController extends Controller
{

    private function pastikanTabelSiap(): void
    {
        if (!Schema::hasTable('harga_tbs_records')) {
            Schema::create('harga_tbs_records', function (Blueprint $table) {
                $table->id();
                $table->date('tanggal_berlaku');
                $table->integer('harga_per_kg');
                $table->integer('selisih')->default(0);
                $table->string('kategori_umur', 50)->default('Umur 10 - 20 Tahun (Optimal)');
                $table->string('keterangan')->nullable();
                $table->string('status', 30)->default('Aktif');
                $table->timestamps();
            });

            DB::table('harga_tbs_records')->insert([
                [
                    'tanggal_berlaku' => '2026-11-26',
                    'harga_per_kg' => 2450,
                    'selisih' => 50,
                    'kategori_umur' => 'Umur 10 - 20 Tahun (Optimal)',
                    'keterangan' => 'Penetapan Disbun Riau & Pabrik Mitra',
                    'status' => 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tanggal_berlaku' => '2026-11-24',
                    'harga_per_kg' => 2400,
                    'selisih' => 30,
                    'kategori_umur' => 'Umur 10 - 20 Tahun (Optimal)',
                    'keterangan' => 'Kenaikan harga CPO global',
                    'status' => 'Riwayat',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tanggal_berlaku' => '2026-11-20',
                    'harga_per_kg' => 2370,
                    'selisih' => -20,
                    'kategori_umur' => 'Umur 10 - 20 Tahun (Optimal)',
                    'keterangan' => 'Penyesuaian rendemen pabrik',
                    'status' => 'Riwayat',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    public function index()
    {
        $this->pastikanTabelSiap();

        $hargas = DB::table('harga_tbs_records')->orderByDesc('tanggal_berlaku')->orderByDesc('id')->get();
        $aktif = $hargas->where('status', 'Aktif')->first() ?? $hargas->first();
        $hargaAktif = $aktif ? $aktif->harga_per_kg : 2450;
        $selisihAktif = $aktif ? $aktif->selisih : 0;
        $hargaTertinggi = $hargas->max('harga_per_kg') ?? $hargaAktif;
        $rataRata = $hargas->count() > 0 ? round($hargas->avg('harga_per_kg')) : $hargaAktif;

        return view('admin.harga_tbs.index', compact('hargas', 'aktif', 'hargaAktif', 'selisihAktif', 'hargaTertinggi', 'rataRata'));
    }

    public function store(Request $request)
    {
        $this->pastikanTabelSiap();

        $request->validate([
            'tanggal_berlaku' => 'required|date',
            'harga_per_kg' => 'required|integer|min:100',
            'kategori_umur' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:200',
            'status' => 'required|string',
        ]);

        $sebelumnya = DB::table('harga_tbs_records')->orderByDesc('tanggal_berlaku')->orderByDesc('id')->first();
        $selisih = $sebelumnya ? ($request->harga_per_kg - $sebelumnya->harga_per_kg) : 0;

        if ($request->status === 'Aktif') {
            DB::table('harga_tbs_records')->where('status', 'Aktif')->update(['status' => 'Riwayat']);
        }

        DB::table('harga_tbs_records')->insert([
            'tanggal_berlaku' => $request->tanggal_berlaku,
            'harga_per_kg' => $request->harga_per_kg,
            'selisih' => $selisih,
            'kategori_umur' => $request->kategori_umur,
            'keterangan' => $request->keterangan ?? 'Penetapan harga TBS harian',
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.harga-tbs.index')->with('success', 'Tarif Harga TBS berhasil diperbarui!');
    }

    public function update(Request $request, $id)
    {
        $this->pastikanTabelSiap();

        if ($request->has('set_active')) {
            DB::table('harga_tbs_records')->update(['status' => 'Riwayat']);
            DB::table('harga_tbs_records')->where('id', $id)->update([
                'status' => 'Aktif',
                'updated_at' => now(),
            ]);
            return back()->with('success', 'Tarif TBS terpilih berhasil dijadikan harga aktif hari ini!');
        }

        $request->validate([
            'tanggal_berlaku' => 'required|date',
            'harga_per_kg' => 'required|integer|min:100',
            'kategori_umur' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:200',
            'status' => 'required|string',
        ]);

        if ($request->status === 'Aktif') {
            DB::table('harga_tbs_records')->where('id', '!=', $id)->update(['status' => 'Riwayat']);
        }

        DB::table('harga_tbs_records')->where('id', $id)->update([
            'tanggal_berlaku' => $request->tanggal_berlaku,
            'harga_per_kg' => $request->harga_per_kg,
            'kategori_umur' => $request->kategori_umur,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.harga-tbs.index')->with('success', 'Data Harga TBS berhasil diubah!');
    }

    public function destroy($id)
    {
        $this->pastikanTabelSiap();
        DB::table('harga_tbs_records')->where('id', $id)->delete();
        return redirect()->route('admin.harga-tbs.index')->with('success', 'Riwayat Harga TBS berhasil dihapus!');
    }

    public function create()
    {
        if (\View::exists('admin.harga_tbs.create')) {
            return view('admin.harga_tbs.create');
        }
        return redirect()->route('admin.harga-tbs.index');
    }

    public function edit($id)
    {
        if (\View::exists('admin.harga_tbs.edit')) {
            $item = \Schema::hasTable('harga_tbs_records')
                ? \DB::table('harga_tbs_records')->where('id', $id)->first()
                : null;
            return view('admin.harga_tbs.edit', compact('item'));
        }
        return redirect()->route('admin.harga-tbs.index');
    }
}
