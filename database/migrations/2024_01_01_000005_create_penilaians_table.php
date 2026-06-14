<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perhitungan_id')->constrained()->onDelete('cascade');
            $table->foreignId('alternatif_id')->constrained()->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained()->onDelete('cascade');
            $table->decimal('nilai', 10, 6);
            $table->timestamps();

            $table->unique(['perhitungan_id', 'alternatif_id', 'kriteria_id'], 'pen_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
