<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilRanking extends Model
{
    use HasFactory;

    protected $fillable = [
        'perhitungan_id',
        'alternatif_id',
        'skor_akhir',
        'ranking',
    ];

    protected $casts = [
        'skor_akhir' => 'decimal:6',
        'ranking' => 'integer',
    ];

    public function perhitungan(): BelongsTo
    {
        return $this->belongsTo(Perhitungan::class);
    }

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class);
    }
}
