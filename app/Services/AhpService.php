<?php

namespace App\Services;

use App\Models\HasilRanking;
use App\Models\Kriteria;
use App\Models\MatriksPerbandingan;
use App\Models\Penilaian;
use App\Models\Perhitungan;
use Illuminate\Support\Facades\DB;

class AhpService
{
    /**
     * Nilai Random Index (RI) berdasarkan Saaty.
     * Digunakan untuk menghitung Consistency Ratio (CR).
     */
    public function getRITable(): array
    {
        return [
            1 => 0,
            2 => 0,
            3 => 0.58,
            4 => 0.90,
            5 => 1.12,
            6 => 1.24,
            7 => 1.32,
            8 => 1.41,
            9 => 1.45,
            10 => 1.49,
        ];
    }

    /**
     * Skala Saaty untuk perbandingan kriteria.
     */
    public function getNilaiSaaty(): array
    {
        return [
            1 => 'Sama penting',
            2 => 'Nilai antara sama penting dan sedikit lebih penting',
            3 => 'Sedikit lebih penting',
            4 => 'Nilai antara sedikit lebih penting dan lebih penting',
            5 => 'Lebih penting',
            6 => 'Nilai antara lebih penting dan sangat lebih penting',
            7 => 'Sangat lebih penting',
            8 => 'Nilai antara sangat lebih penting dan mutlak lebih penting',
            9 => 'Mutlak lebih penting',
        ];
    }

    /**
     * Mengambil matriks perbandingan dari database dan mengubahnya ke array 2D.
     * Matrix[i][j] = nilai perbandingan kriteria i terhadap kriteria j.
     */
    public function hitungMatriks(int $perhitunganId): array
    {
        $perhitungan = Perhitungan::with('matriksPerbandingans.kriteriaA', 'matriksPerbandingans.kriteriaB')
            ->findOrFail($perhitunganId);

        $kriterias = Kriteria::orderBy('id')->get();
        $n = $kriterias->count();

        $kriteriaIds = $kriterias->pluck('id')->toArray();
        $kriteriaIndex = array_flip($kriteriaIds);

        $matrix = array_fill(0, $n, array_fill(0, $n, 0));

        // Isi diagonal dengan 1 (perbandingan dengan diri sendiri)
        for ($i = 0; $i < $n; $i++) {
            $matrix[$i][$i] = 1;
        }

        foreach ($perhitungan->matriksPerbandingans as $mp) {
            $row = $kriteriaIndex[$mp->kriteria_a_id] ?? null;
            $col = $kriteriaIndex[$mp->kriteria_b_id] ?? null;

            if ($row !== null && $col !== null) {
                $matrix[$row][$col] = $mp->nilai;
            }
        }

        return $matrix;
    }

    /**
     * Normalisasi matriks perbandingan.
     * Setiap elemen dibagi dengan jumlah kolomnya.
     */
    public function hitungNormalisasi(array $matrix): array
    {
        $n = count($matrix);
        $normalized = [];

        // Hitung jumlah per kolom
        $colSums = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // Normalisasi: bagi setiap elemen dengan jumlah kolomnya
        for ($i = 0; $i < $n; $i++) {
            $normalized[$i] = [];
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $colSums[$j] != 0
                    ? $matrix[$i][$j] / $colSums[$j]
                    : 0;
            }
        }

        return $normalized;
    }

    /**
     * Priority Vector: rata-rata dari setiap baris matriks ternormalisasi.
     * Menunjukkan bobot prioritas setiap kriteria.
     */
    public function hitungPriorityVector(array $normalizedMatrix): array
    {
        $n = count($normalizedMatrix);
        $priorityVector = [];

        for ($i = 0; $i < $n; $i++) {
            $sum = 0;
            for ($j = 0; $j < $n; $j++) {
                $sum += $normalizedMatrix[$i][$j];
            }
            $priorityVector[$i] = $sum / $n;
        }

        return $priorityVector;
    }

    /**
     * Eigen Value (λ max): jumlah dari (kolom total matriks asli × priority vector).
     */
    public function hitungEigenValue(array $priorityVector, array $originalMatrix): float
    {
        $n = count($priorityVector);

        // Hitung jumlah per kolom dari matriks asli
        $colSums = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $originalMatrix[$i][$j];
            }
        }

        // λ max = Σ(colSum[j] × priorityVector[j])
        $lambdaMax = 0;
        for ($j = 0; $j < $n; $j++) {
            $lambdaMax += $colSums[$j] * $priorityVector[$j];
        }

        return $lambdaMax;
    }

    /**
     * Consistency Index (CI) = (λ max - n) / (n - 1)
     * Mengukur tingkat inkonsistensi matriks perbandingan.
     */
    public function hitungConsistencyIndex(float $lambdaMax, int $n): float
    {
        if ($n <= 1) {
            return 0;
        }

        return ($lambdaMax - $n) / ($n - 1);
    }

    /**
     * Consistency Ratio (CR) = CI / RI
     * Jika CR ≤ 0.1, maka perbandingan dianggap konsisten.
     */
    public function hitungConsistencyRatio(float $ci, int $n): float
    {
        $riTable = $this->getRITable();
        $ri = $riTable[$n] ?? 0;

        if ($ri == 0) {
            return 0;
        }

        return $ci / $ri;
    }

    /**
     * Mengecek apakah perbandingan konsisten (CR ≤ 0.1).
     */
    public function isConsistent(float $cr): bool
    {
        return $cr <= 0.1;
    }

    /**
     * Menghitung ranking akhir berdasarkan skor alternatif.
     * Skor = Σ(bobot_kriteria × nilai_alternatif).
     * Disimpan ke tabel hasil_rankings.
     */
    public function hitungRanking(int $perhitunganId): array
    {
        $perhitungan = Perhitungan::findOrFail($perhitunganId);

        $kriterias = Kriteria::orderBy('id')->get();
        $alternatifs = \App\Models\Alternatif::orderBy('id')->get();

        if ($kriterias->isEmpty() || $alternatifs->isEmpty()) {
            return [];
        }

        $n = $kriterias->count();

        // Hitung AHP untuk mendapatkan bobot kriteria
        $matrix = $this->hitungMatriks($perhitunganId);
        $normalized = $this->hitungNormalisasi($matrix);
        $priorityVector = $this->hitungPriorityVector($normalized);

        // Simpan bobot prioritas secara lokal (tidak mengupdate tabel kriteria)
        $weights = [];
        foreach ($kriterias as $index => $kriteria) {
            $weights[$kriteria->id] = $priorityVector[$index];
        }

        // Hitung skor setiap alternatif
        $scores = [];
        foreach ($alternatifs as $alternatif) {
            $skor = 0;
            foreach ($kriterias as $kIndex => $kriteria) {
                $penilaian = Penilaian::where('perhitungan_id', $perhitunganId)
                    ->where('alternatif_id', $alternatif->id)
                    ->where('kriteria_id', $kriteria->id)
                    ->first();

                $nilai = $penilaian ? $penilaian->nilai : 0;
                $skor += $weights[$kriteria->id] * $nilai;
            }
            $scores[$alternatif->id] = $skor;
        }

        // Urutkan berdasarkan skor tertinggi
        arsort($scores);

        // Hapus data ranking lama
        HasilRanking::where('perhitungan_id', $perhitunganId)->delete();

        $rank = 1;
        $rankings = [];
        foreach ($scores as $alternatifId => $skor) {
            HasilRanking::create([
                'perhitungan_id' => $perhitunganId,
                'alternatif_id' => $alternatifId,
                'skor_akhir' => $skor,
                'ranking' => $rank,
            ]);

            $rankings[] = [
                'alternatif' => $alternatifs->find($alternatifId),
                'skor_akhir' => $skor,
                'ranking' => $rank,
            ];

            $rank++;
        }

        return $rankings;
    }

    /**
     * Mengambil data perhitungan lengkap untuk ditampilkan.
     */
    public function getFullPerhitungan(int $perhitunganId): array
    {
        $perhitungan = Perhitungan::with('matriksPerbandingans', 'penilaians', 'hasilRankings.alternatif')
            ->findOrFail($perhitunganId);

        $kriterias = Kriteria::orderBy('id')->get();
        $n = $kriterias->count();

        $matrix = $this->hitungMatriks($perhitunganId);
        $normalized = $this->hitungNormalisasi($matrix);
        $priorityVector = $this->hitungPriorityVector($normalized);
        $lambdaMax = $this->hitungEigenValue($priorityVector, $matrix);
        $ci = $this->hitungConsistencyIndex($lambdaMax, $n);
        $cr = $this->hitungConsistencyRatio($ci, $n);
        $consistent = $this->isConsistent($cr);
        $ri = $this->getRITable()[$n] ?? 0;

        // Hitung ranking
        $rankings = $this->hitungRanking($perhitunganId);

        return [
            'perhitungan' => $perhitungan,
            'kriterias' => $kriterias,
            'n' => $n,
            'matrix' => $matrix,
            'normalized' => $normalized,
            'priorityVector' => $priorityVector,
            'lambdaMax' => $lambdaMax,
            'ci' => $ci,
            'cr' => $cr,
            'ri' => $ri,
            'isConsistent' => $consistent,
            'rankings' => $rankings,
        ];
    }
}
