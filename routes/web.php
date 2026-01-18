<?php

use Illuminate\Support\Facades\Route;
use App\Models\Cake;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Halaman Pembeli (Public)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // Mengambil semua data kue terbaru dari database untuk ditampilkan di welcome.blade.php
    $cakes = Cake::latest()->get(); 
    return view('welcome', compact('cakes'));
})->name('home');

// Proses Pembelian & Checkout Midtrans
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');

// Route khusus untuk menerima laporan pembayaran dari Midtrans (Webhook)
// WAJIB ditaruh di luar middleware 'auth'
Route::post('/midtrans/callback', [MidtransController::class, 'callback']);


/*
|--------------------------------------------------------------------------
| Autentikasi Admin (Manual)
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Dashboard Admin (Hanya Bisa Diakses Setelah Login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->group(function () {
    
    // Monitoring Pesanan & Daftar Kue
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Kelola Data Kue (Tambah & Hapus)
    Route::post('/cake/store', [AdminController::class, 'storeCake'])->name('admin.cake.store');
    Route::delete('/cake/{id}', [AdminController::class, 'destroyCake'])->name('admin.cake.destroy');
    
});