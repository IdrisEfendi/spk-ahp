<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Perhitungan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_perhitungan',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function matriksPerbandingans(): HasMany
    {
        return $this->hasMany(MatriksPerbandingan::class);
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasilRankings(): HasMany
    {
        return $this->hasMany(HasilRanking::class);
    }
}
