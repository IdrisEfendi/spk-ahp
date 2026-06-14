<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatriksPerbandingan extends Model
{
    use HasFactory;

    protected $fillable = [
        'perhitungan_id',
        'kriteria_a_id',
        'kriteria_b_id',
        'nilai',
    ];

    protected $casts = [
        'nilai' => 'decimal:6',
    ];

    public function perhitungan(): BelongsTo
    {
        return $this->belongsTo(Perhitungan::class);
    }

    public function kriteriaA(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_a_id');
    }

    public function kriteriaB(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_b_id');
    }
}
