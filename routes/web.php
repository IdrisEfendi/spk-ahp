<?php

use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data Kriteria
    Route::resource('kriteria', KriteriaController::class);
    Route::get('kriteria-trash', [TrashController::class, 'kriteriaIndex'])->name('kriteria.trash');
    Route::post('kriteria/{id}/restore', [TrashController::class, 'kriteriaRestore'])->name('kriteria.restore');
    Route::delete('kriteria/{id}/force-delete', [TrashController::class, 'kriteriaForceDelete'])->name('kriteria.force-delete');

    // Master Data Alternatif
    Route::resource('alternatif', AlternatifController::class);
    Route::get('alternatif-trash', [TrashController::class, 'alternatifIndex'])->name('alternatif.trash');
    Route::post('alternatif/{id}/restore', [TrashController::class, 'alternatifRestore'])->name('alternatif.restore');
    Route::delete('alternatif/{id}/force-delete', [TrashController::class, 'alternatifForceDelete'])->name('alternatif.force-delete');

    // Perhitungan
    Route::resource('perhitungan', PerhitunganController::class);

    // Penilaian
    Route::get('penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::get('penilaian/{id}', [PenilaianController::class, 'show'])->name('penilaian.show');
    Route::post('penilaian/{id}', [PenilaianController::class, 'store'])->name('penilaian.store');

    // Ranking
    Route::get('ranking/{id}', [RankingController::class, 'show'])->name('ranking.show');

    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('kriteria', [LaporanController::class, 'kriteria'])->name('kriteria');
        Route::get('alternatif', [LaporanController::class, 'alternatif'])->name('alternatif');
        Route::get('perhitungan/{id}', [LaporanController::class, 'perhitungan'])->name('perhitungan');
        Route::get('export-pdf/{type}/{id?}', [LaporanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('export-excel/{type}/{id?}', [LaporanController::class, 'exportExcel'])->name('export-excel');
    });

    // Profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

require __DIR__.'/auth.php';
