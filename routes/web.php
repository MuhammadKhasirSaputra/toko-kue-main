<?php

// ============================================================
// FILE: routes/web.php — FINAL dengan Midtrans
// ============================================================

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard — admin saja
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin')->name('dashboard');

    // Produk & Kategori — admin saja
    Route::resource('categories', CategoryController::class)->middleware('role:admin');
    Route::resource('products', ProductController::class)->middleware('role:admin');
    Route::get('/export/products', [ProductController::class, 'exportExcel'])
        ->middleware('role:admin')->name('export.products');
    Route::get('/export/products-pdf', [ProductController::class, 'exportPdf'])
        ->middleware('role:admin')->name('export.products.pdf');

    // Penjualan — admin & kasir
    Route::get('/sales', [SaleController::class, 'index'])
        ->middleware('role:admin,kasir')->name('sales.index');
    Route::post('/sales', [SaleController::class, 'store'])
        ->middleware('role:admin,kasir')->name('sales.store');
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])
        ->middleware('role:admin,kasir')->name('sales.receipt');
    Route::post('/sales/payment-status', [SaleController::class, 'updatePaymentStatus'])
        ->middleware('role:admin,kasir')->name('sales.payment.status');

    // Export — admin saja
    Route::get('/export/sales', [SaleController::class, 'exportExcel'])
        ->middleware('role:admin')->name('export.sales');
    Route::get('/export/sales-pdf', [SaleController::class, 'exportPdf'])
        ->middleware('role:admin')->name('export.sales.pdf');

    // Laporan — admin saja
    Route::get('/report/daily', [ReportController::class, 'daily'])
        ->middleware('role:admin')->name('report.daily');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Midtrans callback — tanpa auth (dipanggil oleh server Midtrans)
Route::post('/midtrans/callback', [SaleController::class, 'callback'])
    ->name('midtrans.callback')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

require __DIR__.'/auth.php';