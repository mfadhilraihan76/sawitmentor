<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        foreach (["harga_tbs", "harga_t_b_s", "panens", "panen", "kebuns", "kebun", "petanis", "petani"] as $t) {
            if (Schema::hasTable($t) && !Schema::hasColumn($t, "deleted_at")) {
                Schema::table($t, fn (Blueprint $table) => $table->softDeletes());
            }
        }
    }
    public function down(): void {
        foreach (["harga_tbs", "harga_t_b_s", "panens", "panen", "kebuns", "kebun", "petanis", "petani"] as $t) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, "deleted_at")) {
                Schema::table($t, fn (Blueprint $table) => $table->dropSoftDeletes());
            }
        }
    }
};