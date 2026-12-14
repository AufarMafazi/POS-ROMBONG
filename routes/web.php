<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// --- LOGIKA DASHBOARD UTAMA ---
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        // Arahkan ke Controller Dashboard yang baru kita buat
        return app(TransactionController::class)->dashboard(); 
    } else {
        // Jika Kasir login, langsung lempar ke halaman Transaksi
        return redirect()->route('kasir.index'); 
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// --- GRUP ROUTE YANG BUTUH LOGIN ---
Route::middleware('auth')->group(function () {
    
    // Fitur Profile Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- ROUTE ADMIN (CRUD) ---
    // Resource otomatis membuat route index, create, store, edit, update, destroy
    Route::resource('categories', CategoryController::class);
    Route::resource('menus', MenuController::class);

    Route::get('/admin/transactions', [TransactionController::class, 'history'])->name('admin.transactions.index');
    Route::get('/admin/transactions/{id}', [TransactionController::class, 'show'])->name('admin.transactions.show');

    // --- ROUTE KASIR (TRANSAKSI) ---
    // Halaman Utama Kasir
    Route::get('/kasir', [TransactionController::class, 'index'])->name('kasir.index');
    
    // Aksi Tambah (Plus)
    Route::post('/kasir/add-to-cart/{id}', [TransactionController::class, 'addToCart'])->name('kasir.addToCart');
    
    // Aksi Kurang (Minus) -> TAMBAHKAN INI
    Route::post('/kasir/decrease-cart/{id}', [TransactionController::class, 'decreaseCart'])->name('kasir.decreaseCart');
    
    // Aksi Simpan Transaksi (Checkout)
    Route::post('/kasir/store', [TransactionController::class, 'store'])->name('kasir.store');
    
    
});

require __DIR__.'/auth.php';