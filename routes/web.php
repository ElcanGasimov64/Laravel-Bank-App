<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalletController; // <-- Bütün use-lar ən yuxarıda səliqəli şəkildə toplandı
use Illuminate\Support\Facades\Route;

// Ana səhifə
Route::get('/', function () {
    return view('welcome');
});

// İstifadəçi Paneli (Dashboard)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Giriş etmiş (Auth) istifadəçilərin keçid yolları
Route::middleware('auth')->group(function () {
    
    // Profil tənzimləmələri
    Route::post('/transfer', [WalletController::class, 'transfer'])->name('wallet.transfer');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Bank Cüzdan əməliyyatları (Depozit və Nağdlaşdırma)
    Route::post('/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
    Route::post('/withdraw', [WalletController::class, 'withdraw'])->name('wallet.withdraw');
});

// Autentifikasiya keçidləri (Login/Register və s.)
require __DIR__.'/auth.php';