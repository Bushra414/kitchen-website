<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDealController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminPromotionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes (Maison & Co. Haute Cuisine & Culinary Arts)
|--------------------------------------------------------------------------
*/

// Non-localized APIs (always JSON, fast, decoupled from language prefix)
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/products/quick-view/{id}', [ProductController::class, 'quickView'])->name('products.quick-view');
    Route::get('/products/search', [ProductController::class, 'liveSearch'])->name('products.search');
});

// Admin Management Dashboard (Protected by Spatie Admin Role)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('deals', AdminDealController::class);
    Route::resource('promotions', AdminPromotionController::class);
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/api/notifications/unread-count', [AdminNotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
});

// Localized Storefront Routes
$registerStorefront = function ($prefix = null) {
    Route::group([
        'prefix' => $prefix,
        'middleware' => ['setLocale', 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ], function () use ($prefix) {
        $suffix = $prefix ? ".{$prefix}" : '';

        // Storefront Core Pages
        Route::get('/', [HomeController::class, 'index'])->name('home' . $suffix);
        Route::get('/products', [ProductController::class, 'index'])->name('products.index' . $suffix);
        Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show' . $suffix);

        // Checkout & Orders (Protected - Requires Customer Sign-In)
        Route::middleware(['auth'])->group(function () use ($suffix) {
            Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout' . $suffix);
            Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process' . $suffix);
            Route::get('/order-confirmed/{order_number}', [CheckoutController::class, 'confirmed'])->name('checkout.confirmed' . $suffix);
        });

        // Customer Authentication
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login' . $suffix);
        Route::post('/login', [AuthController::class, 'login'])->name('login.post' . $suffix);
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register' . $suffix);
        Route::post('/register', [AuthController::class, 'register'])->name('register.post' . $suffix);
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout' . $suffix);

        // Customer Account
        Route::middleware(['auth'])->group(function () use ($suffix) {
            Route::get('/account', [AuthController::class, 'account'])->name('account' . $suffix);
            Route::post('/account/profile', [AuthController::class, 'updateProfile'])->name('account.profile' . $suffix);
        });
    });
};

// Register default routes (en without prefix)
$registerStorefront(null);

// Register localized routes for Arabic (/ar/...)
$registerStorefront('ar');
