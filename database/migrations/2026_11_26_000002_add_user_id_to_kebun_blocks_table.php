<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kebun_blocks') && !Schema::hasColumn('kebun_blocks', 'user_id')) {
            Schema::table('kebun_blocks', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kebun_blocks', 'user_id')) {
            Schema::table('kebun_blocks', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }
};