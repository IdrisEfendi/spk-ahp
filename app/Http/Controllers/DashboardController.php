<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilRanking;
use App\Models\Kriteria;
use App\Models\Perhitungan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKriteria = Kriteria::count();
        $totalAlternatif = Alternatif::count();
        $totalPerhitungan = Perhitungan::count();

        $latestRanking = HasilRanking::with('alternatif', 'perhitungan')
            ->orderBy('perhitungan_id', 'desc')
            ->orderBy('ranking')
            ->limit(5)
            ->get();

        $bestRanking = HasilRanking::with('alternatif', 'perhitungan')
            ->where('ranking', 1)
            ->latest()
            ->first();

        $recentPerhitungan = Perhitungan::with('user')
            ->latest()
            ->limit(5)
            ->get();

        // Data untuk grafik ranking terakhir
        $chartData = [];
        if ($latestRanking->isNotEmpty()) {
            $lastPerhitunganId = $latestRanking->first()->perhitungan_id;
            $chartRankings = HasilRanking::with('alternatif')
                ->where('perhitungan_id', $lastPerhitunganId)
                ->orderBy('ranking')
                ->get();

            $chartData = $chartRankings->map(function ($item) {
                return [
                    'label' => $item->alternatif->nama_alternatif ?? $item->alternatif->kode_alternatif,
                    'score' => round($item->skor_akhir, 4),
                ];
            })->toArray();
        }

        return view('dashboard', compact(
            'totalKriteria',
            'totalAlternatif',
            'totalPerhitungan',
            'latestRanking',
            'bestRanking',
            'recentPerhitungan',
            'chartData'
        ));
    }
}
