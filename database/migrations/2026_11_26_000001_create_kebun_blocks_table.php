<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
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

    public function down(): void
    {
        Schema::dropIfExists('kebun_blocks');
    }
};