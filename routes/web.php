<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasswordController;

// Halaman utama langsung ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes Breeze
require __DIR__.'/auth.php';

// Routes setelah login
Route::middleware(['auth'])->group(function () {

    // ========== DASHBOARD ==========
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ========== CAMPAIGN ==========
    Route::prefix('campaigns')->name('campaigns.')->group(function () {
        Route::get('/', [CampaignController::class, 'index'])->name('index');
        Route::get('/create', [CampaignController::class, 'create'])->name('create');
        Route::post('/', [CampaignController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [CampaignController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CampaignController::class, 'update'])->name('update');
        Route::delete('/{id}', [CampaignController::class, 'destroy'])->name('destroy');
    });
    
    // Campaign Show (route khusus tanpa prefix)
    Route::get('/campaign/{campaign}', [CampaignController::class, 'show'])->name('campaign.show');

    // ========== DONATION ==========
    Route::prefix('donasi')->name('donations.')->group(function () {
        Route::get('/', [DonationController::class, 'index'])->name('index');
    });
    
    Route::post('/donasi/{campaign}', [DonationController::class, 'store'])->name('donation.store');

    // ========== PAYMENT ==========
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/create/{campaign_id}', [PaymentController::class, 'create'])->name('create');
        Route::post('/', [PaymentController::class, 'store'])->name('store');
    });

    // ========== PROFILE ==========
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
    
    // Password Update menggunakan ProfileController update juga
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});