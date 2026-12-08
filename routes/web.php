
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProdukController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Route CRUD Brand
Route::resource('brands', BrandController::class);

// Route Produk
Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->name('produk.detail');

Route::get('/tentang-kami', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HalamanController::class, 'kontak'])->name('kontak');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{id}', [CartController::class, 'store'])->name('cart.store');
Route::put('/keranjang/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/pesanan', [OrderController::class, 'index'])->name('pesanan.index');
Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('pesanan.detail');

Route::get('/pembayaran/{id}', [PaymentController::class, 'index'])->name('pembayaran.index');
Route::post('/pembayaran/{id}', [PaymentController::class, 'store'])->name('pembayaran.store');

Route::post('/produk/{id}/review', [ReviewController::class, 'store'])
    ->name('review.store');

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.process');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::resource('/admin/produk', AdminProdukController::class)
    ->names('admin.produk');