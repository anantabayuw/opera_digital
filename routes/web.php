<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Master\BankController;
use App\Http\Controllers\Master\KategoriRekeningController;
use App\Http\Controllers\Master\MappingRekeningController;
use App\Http\Controllers\Master\PaguAnggaranController;
use App\Http\Controllers\Master\PptkController;
use App\Http\Controllers\Master\ProfilPerusahaanController;
use App\Http\Controllers\Master\RekananController;
use App\Http\Controllers\Master\RekeningBelanjaController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Transaksi\KontrakController;
use App\Http\Controllers\Transaksi\PergeseranPaguController;
use App\Http\Controllers\Transaksi\RealisasiAnggaranController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data
    Route::prefix('master')->name('master.')->group(function () {
        // Admin Only Master Data
        Route::middleware('role:admin')->group(function () {
            Route::get('profil', [ProfilPerusahaanController::class, 'index'])->name('profil.index');
            Route::put('profil', [ProfilPerusahaanController::class, 'update'])->name('profil.update');
            Route::resource('kategori-rekening', KategoriRekeningController::class)->except(['create', 'edit', 'show']);
            Route::resource('rekening-belanja', RekeningBelanjaController::class)->except(['create', 'edit', 'show']);
            Route::get('pagu-anggaran/{paguAnggaran}/histori', [PaguAnggaranController::class, 'histori'])->name('pagu-anggaran.histori');
            Route::resource('pagu-anggaran', PaguAnggaranController::class)->except(['create', 'edit', 'show']);
            Route::resource('pptk', PptkController::class)->except(['create', 'edit', 'show']);
            Route::resource('user', UserController::class)->except(['create', 'edit', 'show']);

            // Master Mapping Rekening Belanja (PPTK & Operator)
            Route::get('mapping-rekening', [MappingRekeningController::class, 'index'])->name('mapping-rekening.index');
            Route::get('mapping-rekening/pptk/{pptk}', [MappingRekeningController::class, 'getPptkMapping'])->name('mapping-rekening.pptk.get');
            Route::post('mapping-rekening/pptk/{pptk}', [MappingRekeningController::class, 'updatePptk'])->name('mapping-rekening.pptk.update');
            Route::get('mapping-rekening/operator/{user}', [MappingRekeningController::class, 'getOperatorMapping'])->name('mapping-rekening.operator.get');
            Route::post('mapping-rekening/operator/{user}', [MappingRekeningController::class, 'updateOperator'])->name('mapping-rekening.operator.update');
            Route::get('mapping-rekening/histori/{history}', [MappingRekeningController::class, 'getHistoriDetail'])->name('mapping-rekening.histori.detail');
        });

        // Accessible to Admin & Operator
        Route::resource('bank', BankController::class)->except(['create', 'edit', 'show']);
        Route::resource('rekanan', RekananController::class)->except(['create', 'edit', 'show']);
    });

    // Transaksi
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        // Admin Only Transaksi (Pergeseran PAGU)
        Route::middleware('role:admin')->group(function () {
            Route::get('pergeseran-pagu/{pergeseranPagu}/cetak', [PergeseranPaguController::class, 'cetak'])->name('pergeseran-pagu.cetak');
            Route::resource('pergeseran-pagu', PergeseranPaguController::class);
        });

        // Accessible to Admin & Operator
        Route::get('kontrak/generate-nomor', [KontrakController::class, 'generateNomor'])->name('kontrak.generate-nomor');
        Route::get('kontrak/{kontrak}/cetak', [KontrakController::class, 'cetak'])->name('kontrak.cetak');
        Route::resource('kontrak', KontrakController::class);
        Route::resource('realisasi', RealisasiAnggaranController::class);
    });

    // Laporan (Accessible to Admin & Operator)
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        
        // 1. Laporan Pergeseran PAGU
        Route::get('/pergeseran-pagu', [LaporanController::class, 'pergeseranPagu'])->name('pergeseran-pagu');
        Route::get('/pergeseran-pagu/cetak', [LaporanController::class, 'cetakPergeseranPagu'])->name('pergeseran-pagu.cetak');
        
        // 2. Laporan Realisasi Anggaran dan Sisanya
        Route::get('/realisasi-anggaran', [LaporanController::class, 'realisasiAnggaran'])->name('realisasi-anggaran');
        Route::get('/realisasi-anggaran/cetak', [LaporanController::class, 'cetakRealisasiAnggaran'])->name('realisasi-anggaran.cetak');
        
        // 3. Laporan Kontrak Selesai dan Belum
        Route::get('/kontrak', [LaporanController::class, 'kontrak'])->name('kontrak');
        Route::get('/kontrak/cetak', [LaporanController::class, 'cetakKontrak'])->name('kontrak.cetak');
    });
});
