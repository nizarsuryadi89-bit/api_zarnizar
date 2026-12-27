<?php

use App\Http\Controllers\Web\AdminAuthController;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\AdminMerchantController;
use App\Http\Controllers\Web\AdminPasswordController;
use App\Http\Controllers\Web\PublicReportViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

// Halaman Laporan Publik (bisa dibuka dari HP/laptop mana pun lewat link)
Route::get('/r/{id}', [PublicReportViewController::class, 'show'])->name('reports.public');

// Login (Super Admin & Merchant)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});

// Area Terautentikasi (Super Admin & Merchant)
Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::delete('/admin/reports/{id}', [AdminDashboardController::class, 'destroy'])->name('admin.reports.destroy');
    Route::post('/admin/password', [AdminPasswordController::class, 'update'])->name('admin.password.update');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Kelola Merchant (khusus Super Admin)
    Route::get('/admin/merchants', [AdminMerchantController::class, 'index'])->name('admin.merchants.index');
    Route::post('/admin/merchants', [AdminMerchantController::class, 'store'])->name('admin.merchants.store');
    Route::put('/admin/merchants/{merchant}', [AdminMerchantController::class, 'update'])->name('admin.merchants.update');
    Route::post('/admin/merchants/{merchant}/toggle', [AdminMerchantController::class, 'toggleStatus'])->name('admin.merchants.toggle');
    Route::post('/admin/merchants/{merchant}/regenerate-key', [AdminMerchantController::class, 'regenerateKey'])->name('admin.merchants.regenerate-key');
    Route::delete('/admin/merchants/{merchant}', [AdminMerchantController::class, 'destroy'])->name('admin.merchants.destroy');
});
