<?php

use App\Http\Controllers\PaymentProofVerificationController;
use App\Http\Controllers\Penyewa\AuthController as PenyewaAuthController;
use App\Http\Controllers\Penyewa\PortalController as PenyewaPortalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');

Route::get('/verifikasi/{proof:public_id}', [PaymentProofVerificationController::class, 'show'])
    ->name('verifikasi.bukti');

Route::get('/dashboard', function () {
    return auth()->user()?->isPenyewa()
        ? redirect()->route('penyewa.dashboard')
        : redirect('/admin');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('penyewa')->name('penyewa.')->group(function () {
    Route::get('{property:slug}/masuk', [PenyewaAuthController::class, 'showLogin'])->name('login');
    Route::post('{property:slug}/masuk', [PenyewaAuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.attempt');

    Route::middleware(['auth', 'tenant'])->group(function () {
        Route::get('/', [PenyewaPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('tagihan', [PenyewaPortalController::class, 'tagihan'])->name('tagihan');
        Route::post('tagihan/{payment}/bukti', [PenyewaPortalController::class, 'uploadBukti'])->name('tagihan.bukti');
        Route::get('keluhan', [PenyewaPortalController::class, 'keluhan'])->name('keluhan');
        Route::post('keluhan', [PenyewaPortalController::class, 'storeKeluhan'])->name('keluhan.store');
        Route::get('kontrak', [PenyewaPortalController::class, 'kontrak'])->name('kontrak');
        Route::post('keluar', [PenyewaAuthController::class, 'logout'])->name('logout');
    });
});

require __DIR__.'/auth.php';
