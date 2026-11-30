<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class PanenController extends Controller
{
    private function pastikanTabelSiap(): void
    {
        if (!Schema::hasTable('panen_records')) {
            Schema::create('panen_records', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('kode_panen', 20)->default('PN-001');
                $table->date('tanggal_panen');
                $table->string('nama_petani');
                $table->string('nama_kebun');
                $table->decimal('berat_kg', 10, 2)->default(0);
                $table->integer('harga_per_kg')->default(2450);
                $table->bigInteger('total_pendapatan')->default(0);
                $table->string('kualitas', 30)->default('Grade A');
                $table->string('status', 30)->default('Disetujui');
                $table->timestamps();
            });

            DB::table('panen_records')->insert([
                [
                    'user_id' => 1,
                    'kode_panen' => 'PN-2026-001',
                    'tanggal_panen' => '2026-11-26',
                    'nama_petani' => 'Budi Santoso',
                    'nama_kebun' => 'Kebun Blok A',
                    'berat_kg' => 1420,
                    'harga_per_kg' => 2450,
                    'total_pendapatan' => 3479000,
                    'kualitas' => 'Grade A',
                    'status' => 'Disetujui',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => 1,
                    'kode_panen' => 'PN-2026-002',
                    'tanggal_panen' => '2026-11-25',
                    'nama_petani' => 'Siti Rahayu',
                    'nama_kebun' => 'Kebun Blok D',
                    'berat_kg' => 980,
                    'harga_per_kg' => 2450,
                    'total_pendapatan' => 2401000,
                    'kualitas' => 'Grade A',
                    'status' => 'Disetujui',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => 2,
                    'kode_panen' => 'PN-2026-003',
                    'tanggal_panen' => '2026-11-26',
                    'nama_petani' => 'Ahmad Fauzi',
                    'nama_kebun' => 'Kebun Blok F',
                    'berat_kg' => 650,
                    'harga_per_kg' => 2450,
                    'total_pendapatan' => 1592500,
                    'kualitas' => 'Grade B',
                    'status' => 'Menunggu',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    public function index()
    {
        $this->pastikanTabelSiap();

        $panens = DB::table('panen_records')->orderByDesc('tanggal_panen')->orderByDesc('id')->get();
        $totalBerat = $panens->where('status', 'Disetujui')->sum('berat_kg');
        $totalPendapatan = $panens->where('status', 'Disetujui')->sum('total_pendapatan');
        $jumlahMenunggu = $panens->where('status', 'Menunggu')->count();
        $totalTransaksi = $panens->count();

        return view('admin.panen.index', compact('panens', 'totalBerat', 'totalPendapatan', 'jumlahMenunggu', 'totalTransaksi'));
    }

    public function store(Request $request)
    {
        $this->pastikanTabelSiap();

        $request->validate([
            'tanggal_panen' => 'required|date',
            'nama_petani' => 'required|string|max:100',
            'nama_kebun' => 'required|string|max:100',
            'berat_kg' => 'required|numeric|min:1',
            'harga_per_kg' => 'required|integer|min:100',
            'kualitas' => 'required|string',
            'status' => 'nullable|string',
        ]);

        $isAdmin = strtolower(trim((string) auth()->user()->role)) === 'admin';
        $total = round($request->berat_kg * $request->harga_per_kg);
        $nextId = (DB::table('panen_records')->max('id') ?? 0) + 1;

        DB::table('panen_records')->insert([
            'user_id' => auth()->id(),
            'kode_panen' => 'PN-2026-' . str_pad((string) $nextId, 3, '0', STR_PAD_LEFT),
            'tanggal_panen' => $request->tanggal_panen,
            'nama_petani' => $request->nama_petani,
            'nama_kebun' => $request->nama_kebun,
            'berat_kg' => $request->berat_kg,
            'harga_per_kg' => $request->harga_per_kg,
            'total_pendapatan' => $total,
            'kualitas' => $request->kualitas,
            'status' => $isAdmin ? ($request->status ?? 'Disetujui') : 'Menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', $isAdmin ? 'Data panen berhasil ditambahkan!' : 'Laporan panen berhasil dikirim dan otomatis masuk ke Admin!');
    }

    public function update(Request $request, $id)
    {
        $this->pastikanTabelSiap();

        if ($request->has('approve_only')) {
            DB::table('panen_records')->where('id', $id)->update([
                'status' => 'Disetujui',
                'updated_at' => now(),
            ]);
            return back()->with('success', 'Laporan panen petani telah disetujui!');
        }

        $request->validate([
            'tanggal_panen' => 'required|date',
            'nama_petani' => 'required|string|max:100',
            'nama_kebun' => 'required|string|max:100',
            'berat_kg' => 'required|numeric|min:1',
            'harga_per_kg' => 'required|integer|min:100',
            'kualitas' => 'required|string',
            'status' => 'required|string',
        ]);

        DB::table('panen_records')->where('id', $id)->update([
            'tanggal_panen' => $request->tanggal_panen,
            'nama_petani' => $request->nama_petani,
            'nama_kebun' => $request->nama_kebun,
            'berat_kg' => $request->berat_kg,
            'harga_per_kg' => $request->harga_per_kg,
            'total_pendapatan' => round($request->berat_kg * $request->harga_per_kg),
            'kualitas' => $request->kualitas,
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.panen.index')->with('success', 'Data panen berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->pastikanTabelSiap();
        DB::table('panen_records')->where('id', $id)->delete();
        return redirect()->route('admin.panen.index')->with('success', 'Data panen berhasil dihapus!');
    }

    public function show($id)
    {
        $panen = \Schema::hasTable('panen_records')
            ? \DB::table('panen_records')->where('id', $id)->first()
            : \App\Models\Panen::findOrFail($id);
        abort_if(!$panen, 404);
        return view('admin.panen.index', compact('panen'));
    }
}
