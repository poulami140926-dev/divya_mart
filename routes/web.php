<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommissionController;
use App\Http\Controllers\Admin\HomeBannerController;
use App\Http\Controllers\Admin\ProductReviewController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\SellerApplicationsController;
use App\Http\Controllers\Admin\SellerCategoryRequestController as AdminSellerCategoryRequestController;
use App\Http\Controllers\CategoryBrowserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\SellerAuthController;
use App\Http\Controllers\SellerRegistrationController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\VendorCategoryRequestController;
use App\Http\Controllers\VendorDashboardController;
use App\Http\Controllers\VendorProductController;
use Illuminate\Support\Facades\Route;

// User Storefront Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/categories', [CategoryBrowserController::class, 'index'])->name('categories');
Route::view('/about', 'about')->name('about');
Route::view('/shopping-guide', 'shopping-guide')->name('shopping-guide');
Route::view('/return-refund', 'return-refund')->name('return-refund');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');
Route::view('/terms-and-conditions', 'terms-and-conditions')->name('terms-and-conditions');
Route::get('/products', [ProductCatalogController::class, 'index'])->name('products');
Route::get('/ev-products', [ProductCatalogController::class, 'index'])->name('products.ev');
Route::get('/puja-samagri', [ProductCatalogController::class, 'index'])->name('products.puja');
Route::get('/product-details/{slug?}', [ProductCatalogController::class, 'show'])->name('product.details');
Route::view('/astrology', 'astrology')->name('astrology');
Route::view('/cart', 'cart')->name('cart');
Route::view('/checkout', 'checkout')->name('checkout');
Route::view('/wishlist', 'wishlist')->name('wishlist');
Route::view('/contact', 'contact')->name('contact');
Route::view('/account', 'account')
    ->middleware('auth:web')
    ->name('account');
Route::middleware('guest:web')->group(function () {
    Route::get('/login', [UserAuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [UserAuthController::class, 'login'])->name('login.store');
    Route::get('/register', [UserAuthController::class, 'createRegistration'])->name('register');
    Route::post('/register', [UserAuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [UserAuthController::class, 'logout'])
    ->middleware('auth:web')
    ->name('logout');
Route::view('/order-success', 'order-success')->name('order.success');
Route::view('/track-order', 'order-success')->name('track');

// Seller Onboarding Routes
Route::get('/join-as-seller', [SellerRegistrationController::class, 'create'])->name('seller.join');
Route::post('/join-as-seller/validate-step', [SellerRegistrationController::class, 'validateStep'])->name('seller.join.validate-step');
Route::post('/join-as-seller/reset', [SellerRegistrationController::class, 'resetDraft'])->name('seller.join.reset');
Route::post('/join-as-seller', [SellerRegistrationController::class, 'store'])->name('seller.join.store');
Route::get('/join-as-seller/success/{applicationNumber}', [SellerRegistrationController::class, 'success'])->name('seller.join.success');
Route::get('/seller/login', [SellerAuthController::class, 'create'])->name('seller.login');
Route::post('/seller/login', [SellerAuthController::class, 'store'])->name('seller.login.store');
Route::post('/seller/logout', [SellerAuthController::class, 'destroy'])
    ->middleware('auth:seller')
    ->name('seller.logout');

// Admin Portal Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->get('/login', [AuthController::class, 'create'])->name('login');
    Route::middleware('guest:admin')->post('/login', [AuthController::class, 'store'])->name('login.store');
    Route::middleware('auth:admin')->post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::middleware(['auth:admin', 'admin'])->get('/', 'App\Http\Controllers\Admin\AdminDashboardController@index')->name('dashboard');
    Route::middleware(['auth:admin', 'admin'])->get('/seller-applications', [SellerApplicationsController::class, 'index'])->name('seller-applications');
    Route::middleware(['auth:admin', 'admin'])->get('/seller-applications/{seller}', [SellerApplicationsController::class, 'show'])->name('seller-applications.show');
    Route::middleware(['auth:admin', 'admin'])->group(function () {
        Route::get('/products', [ProductReviewController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductReviewController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductReviewController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductReviewController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductReviewController::class, 'update'])->name('products.update');
        Route::post('/products/{product}/reject', [ProductReviewController::class, 'reject'])->name('products.reject');

        Route::get('/category-requests', [AdminSellerCategoryRequestController::class, 'index'])->name('category-requests.index');
        Route::post('/category-requests/{categoryRequest}/approve', [AdminSellerCategoryRequestController::class, 'approve'])->name('category-requests.approve');
        Route::post('/category-requests/{categoryRequest}/reject', [AdminSellerCategoryRequestController::class, 'reject'])->name('category-requests.reject');

        Route::post('/seller-applications/{seller}/approve', [SellerApplicationsController::class, 'approve'])->name('seller-applications.approve');
        Route::post('/seller-applications/{seller}/reject', [SellerApplicationsController::class, 'reject'])->name('seller-applications.reject');

        Route::get('/commissions', [CommissionController::class, 'index'])->name('commissions.index');
        Route::put('/commissions/{category}', [CommissionController::class, 'update'])->name('commissions.update');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::patch('/categories/{category}/restore', [CategoryController::class, 'restore'])->name('categories.restore');

        Route::resource('web-settings/banners', HomeBannerController::class)
            ->except(['show'])
            ->names('web-settings.banners');
        Route::resource('web-settings/promotions', PromotionController::class)
            ->except(['show'])
            ->names('web-settings.promotions');
    });
});

// Vendor Portal Routes
Route::prefix('vendor')->name('vendor.')->group(function () {
    Route::middleware(['auth:seller', 'approved-seller'])->group(function () {
        Route::get('/', VendorDashboardController::class)->name('dashboard');
        Route::get('/products', [VendorProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [VendorProductController::class, 'create'])->name('products.create');
        Route::post('/products', [VendorProductController::class, 'store'])->name('products.store');
        Route::get('/category-requests', [VendorCategoryRequestController::class, 'index'])->name('category-requests.index');
        Route::post('/category-requests', [VendorCategoryRequestController::class, 'store'])->name('category-requests.store');
    });
});
