<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('kelas')->nullable()->after('role'); // Kosong jika Admin, terisi jika Guru (misal: 'Kelas A')
        });

        Schema::table('murids', function (Blueprint $table) {
            $table->string('kelas')->default('Kelas A')->after('nama_lengkap'); // Penanda kelas murid
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });

        Schema::table('murids', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });
    }
};