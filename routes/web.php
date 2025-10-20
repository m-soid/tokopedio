<?php

use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('dashboard', UserController::class)->middleware(['auth', 'verified']);
Route::resource('riwayat', RiwayatController::class)->middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::get('/seller', function () {
//     return view('seller.index');
// });

Route::middleware(['auth','verified','role:seller'])->group(Function (){
    Route::resource('seller', SellerController::class);
    Route::resource('seller/produk', ProdukController::class);
    Route::resource('pesanan', PesananController::class);
});

require __DIR__.'/auth.php';
