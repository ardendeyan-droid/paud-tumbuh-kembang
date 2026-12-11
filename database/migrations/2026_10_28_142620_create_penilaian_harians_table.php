<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('penilaian_harians', function (Blueprint $table) {
        $table->id();
        $table->foreignId('murid_id')->constrained('murids')->onDelete('cascade');
        $table->date('tanggal_penilaian');
        $table->enum('skala_penilaian', ['BB', 'MB', 'BSH', 'BSB']);
        $table->text('catatan_observasi')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_harians');
    }
};
