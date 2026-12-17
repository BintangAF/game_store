<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
 | Route asli (terhubung ke database). Nama route sama dengan docs/04-DATA-CONTRACT.md
 | sehingga view tidak perlu diubah. routes/preview.php (data contoh) tidak dipakai lagi.
 */

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/game/{game:slug}', [GameController::class, 'show'])->name('games.show');
Route::get('/about', [PageController::class, 'about'])->name('about');


// ---------- Tamu (belum login) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:15,1')
        ->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
<<<<<<< HEAD
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
=======
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:15,1')
        ->name('register.store');
>>>>>>> origin/main

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
});

// Tautan reset dari email boleh dibuka siapa saja, termasuk user yang sedang login
// (mis. yang meminta tautan dari halaman Account details).
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

// ---------- Harus login ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    Route::delete('/cart/{game:slug}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{game:slug}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::get('/collection', [LibraryController::class, 'index'])->name('collection');

    Route::post('/reviews', [ReviewController::class, 'store'])->middleware('verified')->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Detail akun / keamanan
    Route::get('/account', [AccountController::class, 'show'])->name('account');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::post('/account/password/reset-link', [AccountController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('account.password.reset-link');


    // Klaim game gratis: langsung masuk library/koleksi tanpa pembayaran
    Route::post('/claim', [LibraryController::class, 'claim'])->middleware('verified')->name('games.claim');

    // Checkout + pembayaran Midtrans (cukup login, tidak perlu verifikasi email)
    Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::get('/checkout/review', [CheckoutController::class, 'review'])->name('checkout.review');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/status', [CheckoutController::class, 'status'])->name('checkout.status');
    Route::get('/checkout/sync', [CheckoutController::class, 'sync'])->name('checkout.sync');
    Route::post('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

    Route::get('/game/{game:slug}/download', [GameController::class, 'download'])
        ->middleware('throttle:10,1') // max 10 download per menit
        ->name('download');
});

// Notifikasi (webhook) dari server Midtrans: publik, tanpa login. Diamankan dengan signature_key.
// Daftarkan URL-nya di dashboard Midtrans: Settings > Configuration > Payment Notification URL.
Route::post('/midtrans/notification', MidtransWebhookController::class)->name('midtrans.notification');
