<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\SellerRegistrationController;
use Illuminate\Support\Facades\Route;

// User Storefront Routes
Route::view('/', 'index')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/products', 'products')->name('products');
Route::view('/ev-products', 'products')->name('products.ev');
Route::view('/puja-samagri', 'products')->name('products.puja');
Route::view('/product-details', 'product-details')->name('product.details');
Route::view('/astrology', 'astrology')->name('astrology');
Route::view('/cart', 'cart')->name('cart');
Route::view('/checkout', 'checkout')->name('checkout');
Route::view('/wishlist', 'wishlist')->name('wishlist');
Route::view('/contact', 'contact')->name('contact');
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');
Route::view('/order-success', 'order-success')->name('order.success');
Route::view('/track-order', 'order-success')->name('track');

// Seller Onboarding Routes
Route::get('/join-as-seller', [SellerRegistrationController::class, 'create'])->name('seller.join');
Route::post('/join-as-seller/validate-step', [SellerRegistrationController::class, 'validateStep'])->name('seller.join.validate-step');
Route::post('/join-as-seller/reset', [SellerRegistrationController::class, 'resetDraft'])->name('seller.join.reset');
Route::post('/join-as-seller', [SellerRegistrationController::class, 'store'])->name('seller.join.store');
Route::get('/join-as-seller/success/{applicationNumber}', [SellerRegistrationController::class, 'success'])->name('seller.join.success');

// Admin Portal Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->get('/login', [AuthController::class, 'create'])->name('login');
    Route::middleware('guest')->post('/login', [AuthController::class, 'store'])->name('login.store');
    Route::middleware('auth')->post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::middleware(['auth', 'admin'])->get('/', 'App\Http\Controllers\Admin\AdminDashboardController@index')->name('dashboard');
});

// Vendor Portal Routes
Route::prefix('vendor')->name('vendor.')->group(function () {
    Route::view('/', 'vendor.dashboard')->name('dashboard');
});
