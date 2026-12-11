<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sekolah_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('sekolah_profiles', 'gambar_login')) {
                $table->string('gambar_login')->nullable()->after('tahun_ajaran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sekolah_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('sekolah_profiles', 'gambar_login')) {
                $table->dropColumn('gambar_login');
            }
        });
    }
};
