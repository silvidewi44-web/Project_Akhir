<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReportController;
// TAMBAHAN 1: Import Controller Register
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Home (Publik)
Route::get('/', [HomeController::class, 'index'])->name('home');

// === TAMBAHAN 2: ROUTE REGISTER (KHUSUS TAMU / GUEST) ===
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

// === ROUTE UNTUK USER (HARUS LOGIN) ===
Route::middleware('auth')->group(function () {

    // Keranjang & Checkout
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Pesanan Saya (User)
    Route::get('/pesanan-saya', [HomeController::class, 'orders'])->name('orders');

    // Fitur User Lainnya
    Route::put('/pesanan-saya/{id}/cancel', [HomeController::class, 'cancelOrder'])->name('front.cancel_order');
    Route::post('/pesanan-saya/{id}/upload', [HomeController::class, 'uploadProof'])->name('front.upload_proof');
    Route::post('/review', [ReviewController::class, 'store'])->name('front.review.store');

    // Profil
    Route::get('/profil', [HomeController::class, 'profile'])->name('front.profile');
    Route::put('/profil', [HomeController::class, 'updateProfile'])->name('front.profile.update');
});

// === ROUTE UNTUK ADMIN ===
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Data
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('orders', OrderController::class);

    Route::get('/orders/{id}/print', [OrderController::class, 'printInvoice'])->name('orders.print');

    // Tambah Stok Cepat
    Route::put('/products/{id}/add-stock', [ProductController::class, 'addStock'])->name('products.addStock');
    // Update Diskon Cepat
    Route::put('/products/{id}/update-discount', [ProductController::class, 'updateDiscount'])->name('products.updateDiscount');

    // Laporan
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__ . '/auth.php';
