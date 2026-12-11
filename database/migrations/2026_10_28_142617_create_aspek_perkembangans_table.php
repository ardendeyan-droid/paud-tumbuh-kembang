<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspek_perkembangans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_aspek');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspek_perkembangans');
    }
};