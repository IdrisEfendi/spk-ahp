<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kriteria extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'deskripsi',
        'bobot',
    ];

    protected $casts = [
        'bobot' => 'decimal:4',
    ];

    public function matriksPerbandinganA(): HasMany
    {
        return $this->hasMany(MatriksPerbandingan::class, 'kriteria_a_id');
    }

    public function matriksPerbandinganB(): HasMany
    {
        return $this->hasMany(MatriksPerbandingan::class, 'kriteria_b_id');
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }
}
