<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('kelas', 'nama_kelas')) {
                $table->string('nama_kelas')->unique()->after('id');
            }
            if (!Schema::hasColumn('kelas', 'rentang_usia')) {
                $table->string('rentang_usia')->nullable()->after('nama_kelas');
            }
            if (!Schema::hasColumn('kelas', 'kapasitas')) {
                $table->unsignedInteger('kapasitas')->default(20)->after('rentang_usia');
            }
            if (!Schema::hasColumn('kelas', 'wali_kelas')) {
                $table->string('wali_kelas')->nullable()->after('kapasitas');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $cols = array_filter(
                ['nama_kelas', 'rentang_usia', 'kapasitas', 'wali_kelas'],
                fn($c) => Schema::hasColumn('kelas', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
