<?php

use App\Http\Controllers\AdminPakaianController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Jalur akses Controller ke Route [cite: 143]
use App\Models\Pakaian;

/* --- Route untuk Halaman Depan --- */

// Route untuk Homepage (/) [cite: 144, 145]
// Akan mengarah ke HomeController dengan function index
Route::get('/', [HomeController::class, 'index'])->name('home'); 

Route::get('tentang', function () {
    return view('tentang');
});

/* --- Route untuk CRUD (ItemController) --- */

// Menggunakan resource agar seluruh fungsi CRUD di ItemController otomatis terdefinisi [cite: 279]
Route::resource('/admin/pakaian', AdminPakaianController::class)->names([
    'index' => 'admin.pakaian.index',
    'create' => 'admin.pakaian.create',
    'store' => 'admin.pakaian.store',
    'edit' => 'admin.pakaian.edit',
    'destroy' => 'admin.pakaian.destroy',
]);

Route::put('/admin/pakaian/{pakaian}', [AdminPakaianController::class, 'update'])
    ->name('admin.pakaian.update');