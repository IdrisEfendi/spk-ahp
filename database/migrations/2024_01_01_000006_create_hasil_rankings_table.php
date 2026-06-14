<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perhitungan_id')->constrained()->onDelete('cascade');
            $table->foreignId('alternatif_id')->constrained()->onDelete('cascade');
            $table->decimal('skor_akhir', 10, 6);
            $table->integer('ranking');
            $table->timestamps();

            $table->unique(['perhitungan_id', 'alternatif_id'], 'hr_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_rankings');
    }
};
