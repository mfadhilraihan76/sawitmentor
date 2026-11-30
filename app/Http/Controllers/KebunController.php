<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class KebunController extends Controller
{
    private function pastikanTabelSiap(): void
    {
        if (!Schema::hasTable('kebun_blocks')) {
            Schema::create('kebun_blocks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('kode_blok', 10)->default('A');
                $table->string('nama_kebun');
                $table->string('nama_petani');
                $table->decimal('luas', 8, 2)->default(0);
                $table->integer('jumlah_pohon')->default(0);
                $table->integer('umur_tanaman')->default(0);
                $table->integer('produktivitas')->default(80);
                $table->string('status')->default('Aktif');
                $table->timestamps();
            });

            DB::table('kebun_blocks')->insert([
                [
                    'user_id' => 1,
                    'kode_blok' => 'A',
                    'nama_kebun' => 'Kebun Blok A',
                    'nama_petani' => 'Budi Santoso',
                    'luas' => 4.5,
                    'jumlah_pohon' => 630,
                    'umur_tanaman' => 8,
                    'produktivitas' => 92,
                    'status' => 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => 1,
                    'kode_blok' => 'D',
                    'nama_kebun' => 'Kebun Blok D',
                    'nama_petani' => 'Siti Rahayu',
                    'luas' => 3.8,
                    'jumlah_pohon' => 534,
                    'umur_tanaman' => 6,
                    'produktivitas' => 87,
                    'status' => 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => 1,
                    'kode_blok' => 'F',
                    'nama_kebun' => 'Kebun Blok F',
                    'nama_petani' => 'Ahmad Fauzi',
                    'luas' => 5.2,
                    'jumlah_pohon' => 728,
                    'umur_tanaman' => 12,
                    'produktivitas' => 54,
                    'status' => 'Perlu Perawatan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    public function index()
    {
        $this->pastikanTabelSiap();

        $kebuns = DB::table('kebun_blocks')->orderByDesc('id')->get();
        $totalKebun = $kebuns->count();
        $totalLuas = $kebuns->sum('luas');
        $totalPohon = $kebuns->sum('jumlah_pohon');
        $avgProd = $totalKebun > 0 ? round($kebuns->avg('produktivitas')) : 0;

        return view('admin.kebun.index', compact('kebuns', 'totalKebun', 'totalLuas', 'totalPohon', 'avgProd'));
    }

    public function store(Request $request)
    {
        $this->pastikanTabelSiap();

        $request->validate([
            'kode_blok' => 'required|max:5',
            'nama_kebun' => 'required|string|max:100',
            'nama_petani' => 'required|string|max:100',
            'luas' => 'required|numeric|min:0.1',
            'jumlah_pohon' => 'required|integer|min:1',
            'umur_tanaman' => 'required|integer|min:1',
            'produktivitas' => 'nullable|integer|min:0|max:100',
            'status' => 'nullable|string',
        ]);

        $isAdmin = strtolower(trim((string) auth()->user()->role)) === 'admin';

        DB::table('kebun_blocks')->insert([
            'user_id' => auth()->id(),
            'kode_blok' => strtoupper($request->kode_blok),
            'nama_kebun' => $request->nama_kebun,
            'nama_petani' => $request->nama_petani,
            'luas' => $request->luas,
            'jumlah_pohon' => $request->jumlah_pohon,
            'umur_tanaman' => $request->umur_tanaman,
            'produktivitas' => $request->produktivitas ?? 75,
            'status' => $isAdmin ? ($request->status ?? 'Aktif') : 'Menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', $isAdmin ? 'Data kebun berhasil ditambahkan!' : 'Pengajuan kebun berhasil dikirim dan otomatis masuk ke Admin!');
    }

    public function update(Request $request, $id)
    {
        $this->pastikanTabelSiap();

        if ($request->has('approve_only')) {
            DB::table('kebun_blocks')->where('id', $id)->update([
                'status' => 'Aktif',
                'updated_at' => now(),
            ]);
            return back()->with('success', 'Pengajuan kebun petani telah disetujui (Aktif)!');
        }

        $request->validate([
            'kode_blok' => 'required|max:5',
            'nama_kebun' => 'required|string|max:100',
            'nama_petani' => 'required|string|max:100',
            'luas' => 'required|numeric|min:0.1',
            'jumlah_pohon' => 'required|integer|min:1',
            'umur_tanaman' => 'required|integer|min:1',
            'produktivitas' => 'required|integer|min:0|max:100',
            'status' => 'required|string',
        ]);

        DB::table('kebun_blocks')->where('id', $id)->update([
            'kode_blok' => strtoupper($request->kode_blok),
            'nama_kebun' => $request->nama_kebun,
            'nama_petani' => $request->nama_petani,
            'luas' => $request->luas,
            'jumlah_pohon' => $request->jumlah_pohon,
            'umur_tanaman' => $request->umur_tanaman,
            'produktivitas' => $request->produktivitas,
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.kebun.index')->with('success', 'Data kebun berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->pastikanTabelSiap();
        DB::table('kebun_blocks')->where('id', $id)->delete();
        return redirect()->route('admin.kebun.index')->with('success', 'Data kebun berhasil dihapus!');
    }

    public function show($id)
    {
        $kebun = \App\Models\Kebun::findOrFail($id);
        return view('admin.kebun.show', compact('kebun'));
    }
}
