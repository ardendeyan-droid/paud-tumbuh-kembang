<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penilaian_harians', function (Blueprint $table) {
            if (!Schema::hasColumn('penilaian_harians', 'indikator_id')) {
                $table->foreignId('indikator_id')
                    ->nullable()
                    ->after('murid_id')
                    ->constrained('indikators')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('penilaian_harians', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('indikator_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('penilaian_harians', function (Blueprint $table) {
            if (Schema::hasColumn('penilaian_harians', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            if (Schema::hasColumn('penilaian_harians', 'indikator_id')) {
                $table->dropConstrainedForeignId('indikator_id');
            }
        });
    }
};
