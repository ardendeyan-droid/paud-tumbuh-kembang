<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penilaian_harians', function (Blueprint $table) {
            if (!Schema::hasColumn('penilaian_harians', 'foto_bukti')) {
                $table->string('foto_bukti')->nullable()->after('catatan_observasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penilaian_harians', function (Blueprint $table) {
            if (Schema::hasColumn('penilaian_harians', 'foto_bukti')) {
                $table->dropColumn('foto_bukti');
            }
        });
    }
};