<?php

use App\Http\Controllers\SawController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Penilaian;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('beranda');
});


Route::get('/home', function () {
    $totalKriteria = Kriteria::count();
    $totalSiswa    = Alternatif::count();

    // Prioritas: waktu hitung ulang SAW → penilaian terbaru → alternatif terbaru → kriteria terbaru
    $lastUpdate = Cache::get('saw_last_calculated')
                  ?? Penilaian::latest('updated_at')->value('updated_at')
                  ?? Alternatif::latest('updated_at')->value('updated_at')
                  ?? Kriteria::latest('updated_at')->value('updated_at');

    return view('home', compact('totalKriteria', 'totalSiswa', 'lastUpdate'));
})->middleware(['auth', 'verified', 'siswa'])->name('home');

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        $totalKriteria = Kriteria::count();
        $totalSiswa    = Alternatif::count();

        // Prioritas: waktu hitung ulang SAW → penilaian terbaru → alternatif terbaru → kriteria terbaru
        $lastUpdate = Cache::get('saw_last_calculated')
                      ?? Penilaian::latest('updated_at')->value('updated_at')
                      ?? Alternatif::latest('updated_at')->value('updated_at')
                      ?? Kriteria::latest('updated_at')->value('updated_at');

        return view('dashboard', compact('totalKriteria', 'totalSiswa', 'lastUpdate'));
    })->name('dashboard');

    Route::get('/analisis', [SawController::class, 'analisis'])->name('analisis');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPDF'])->name('laporan.cetak-pdf');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
    
require __DIR__ . '/auth.php';
