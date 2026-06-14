<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matriks_perbandingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perhitungan_id')->constrained()->onDelete('cascade');
            $table->foreignId('kriteria_a_id')->constrained('kriterias')->onDelete('cascade');
            $table->foreignId('kriteria_b_id')->constrained('kriterias')->onDelete('cascade');
            $table->decimal('nilai', 10, 6);
            $table->timestamps();

            $table->unique(['perhitungan_id', 'kriteria_a_id', 'kriteria_b_id'], 'mp_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matriks_perbandingans');
    }
};
