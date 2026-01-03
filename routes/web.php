<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\NaiveBayesController;
use App\Http\Controllers\NaiveBayesFormController;
use App\Http\Controllers\HasilSpkController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth routes (from Laravel Breeze)
require __DIR__.'/auth.php';

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Alternatif routes
    Route::resource('alternatif', AlternatifController::class);
    
    // Kriteria routes
    Route::resource('kriteria', KriteriaController::class);
    
    // Naive Bayes routes
    Route::prefix('naive-bayes')->group(function () {
        Route::get('/', [NaiveBayesController::class, 'index'])->name('naive-bayes.index');
        Route::get('/hitung', [NaiveBayesFormController::class, 'index'])->name('naive-bayes.hitung.form');
        Route::post('/hitung', [NaiveBayesController::class, 'hitung'])->name('naive-bayes.hitung');
        Route::get('/hasil/{id}', [NaiveBayesController::class, 'hasil'])->name('naive-bayes.hasil');
        Route::get('/visualisasi/{id}', [NaiveBayesController::class, 'visualisasi'])->name('naive-bayes.visualisasi');
    });
    
    // Hasil SPK routes
    Route::prefix('hasil')->group(function () {
        Route::get('/', [HasilSpkController::class, 'index'])->name('hasil.index');
        Route::get('/{id}', [HasilSpkController::class, 'show'])->name('hasil.show');
        Route::post('/bandingkan', [HasilSpkController::class, 'bandingkan'])->name('hasil.bandingkan');
    });
    
    // Export routes
    Route::prefix('export')->group(function () {
        Route::get('/pdf', [ExportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/excel', [ExportController::class, 'exportExcel'])->name('export.excel');
        Route::get('/detail-pdf/{id}', [ExportController::class, 'exportDetailPdf'])->name('export.detail-pdf');
    });

    // Dalam group kriteria
Route::post('/kriteria/normalize', [KriteriaController::class, 'normalizeBobot'])->name('kriteria.normalize');
});