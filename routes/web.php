<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDealController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminPromotionController;
use App\Http\Controllers\Admin\AdminReportsController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminShippingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\FcmController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes (Ebadah Company Haute Cuisine & Culinary Arts)
|--------------------------------------------------------------------------
*/

// Non-localized APIs (always JSON, fast, decoupled from language prefix)
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/products/quick-view/{id}', [ProductController::class, 'quickView'])->name('products.quick-view');
    Route::get('/products/search', [ProductController::class, 'liveSearch'])->middleware('throttle:60,1')->name('products.search');

    // Cart API (Session-based, with DB validation & sanitization)
    Route::get('/cart', [CartController::class, 'getCart'])->name('cart.get');
    Route::post('/cart/sync', [CartController::class, 'syncCart'])->name('cart.sync');
    Route::post('/cart/item/{productId}/remove', [CartController::class, 'removeItem'])->name('cart.item.remove');
    // Promo Code Validation API (On-the-spot checkout discount)
    Route::post('/promo/validate', [CheckoutController::class, 'validatePromo'])->name('promo.validate');
    // Dynamic Delivery & Shipping API
    Route::post('/shipping/calculate', [CheckoutController::class, 'calculateShipping'])->name('shipping.calculate');
    Route::get('/shipping/rates', [CheckoutController::class, 'getShippingRates'])->name('shipping.rates');
    // Save/Update Checkout Delivery Address
    Route::post('/checkout/address/save', [CheckoutController::class, 'saveAddress'])->name('checkout.address.save');

    // Firebase Cloud Messaging & Notifications API (Rate Limited & Protected)
    Route::middleware(['throttle:60,1'])->group(function () {
        Route::post('/fcm/register', [FcmController::class, 'register'])->name('fcm.register');
        Route::post('/fcm/unregister', [FcmController::class, 'unregister'])->name('fcm.unregister');
        Route::get('/notifications', [FcmController::class, 'getNotifications'])->name('notifications.get');
        Route::post('/notifications/{id}/read', [FcmController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [FcmController::class, 'markAllRead'])->name('notifications.read-all');
    });
});

// Admin Management Dashboard (Protected by Spatie Admin Role)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin', 'setLocale'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [AdminReportsController::class, 'index'])->name('reports.index');
    Route::patch('/products/{id}/restore', [AdminProductController::class, 'restore'])->name('products.restore');
    Route::delete('/products/{id}/force-delete', [AdminProductController::class, 'forceDelete'])->name('products.force-delete');
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('deals', AdminDealController::class);
    Route::resource('promotions', AdminPromotionController::class);
    Route::resource('users', AdminUserController::class);
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/shipping', [AdminShippingController::class, 'index'])->name('shipping.index');
    Route::post('/shipping/settings', [AdminShippingController::class, 'updateSettings'])->name('shipping.settings');
    Route::post('/shipping/rates', [AdminShippingController::class, 'updateRates'])->name('shipping.rates');
    Route::post('/shipping/reset-defaults', [AdminShippingController::class, 'resetDefaults'])->name('shipping.reset');
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/fcm/test', [FcmController::class, 'testPush'])->name('fcm.test');
    Route::get('/set-locale/{lang}', function ($lang) {
        if (in_array($lang, ['ar', 'en'])) {
            session(['locale' => $lang]);
            \Illuminate\Support\Facades\Cookie::queue('app_locale', $lang, 60 * 24 * 365);
            if (\Illuminate\Support\Facades\Auth::check()) {
                \Illuminate\Support\Facades\Auth::user()->update(['preferred_locale' => $lang]);
            }
        }
        return redirect()->back(fallback: route('admin.dashboard'));
    })->name('set-locale');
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
        Route::get('/search', [SearchController::class, 'index'])->name('search' . $suffix);

        // Reviews (Protected - Requires Customer Sign-In)
        Route::middleware(['auth'])->group(function () use ($suffix) {
            Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store' . $suffix);
            Route::patch('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update' . $suffix);
            Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy' . $suffix);
        });

        // Checkout & Orders (Protected - Requires Customer Sign-In)
        Route::middleware(['auth'])->group(function () use ($suffix) {
            Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout' . $suffix);
            Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process' . $suffix);
            Route::get('/order-confirmed/{order_number}', [CheckoutController::class, 'confirmed'])->name('checkout.confirmed' . $suffix);
        });

        // Customer Authentication (Consolidated under UserController)
        Route::get('/login', [UserController::class, 'showLogin'])->name('login' . $suffix);
        Route::post('/login', [UserController::class, 'login'])->middleware('throttle:5,1')->name('login.post' . $suffix);
        Route::get('/register', [UserController::class, 'showRegister'])->name('register' . $suffix);
        Route::post('/register', [UserController::class, 'register'])->middleware('throttle:5,1')->name('register.post' . $suffix);
        Route::post('/logout', [UserController::class, 'logout'])->name('logout' . $suffix);

        // Customer Account & Portal
        Route::middleware(['auth'])->group(function () use ($suffix) {
            Route::get('/account', [CustomerAccountController::class, 'index'])->name('account' . $suffix);
            Route::post('/account/profile', [CustomerAccountController::class, 'updateProfile'])->name('account.profile' . $suffix);
            Route::post('/account/password', [CustomerAccountController::class, 'changePassword'])->name('account.password' . $suffix);
            Route::post('/account/orders/{order}/cancel', [CustomerAccountController::class, 'cancelOrder'])->name('account.orders.cancel' . $suffix);
            Route::get('/account/orders/{order}/invoice', [CustomerAccountController::class, 'invoice'])->name('account.orders.invoice' . $suffix);
            Route::post('/account/addresses', [CustomerAccountController::class, 'storeAddress'])->name('account.addresses.store' . $suffix);
            Route::put('/account/addresses/{address}', [CustomerAccountController::class, 'updateAddress'])->name('account.addresses.update' . $suffix);
            Route::delete('/account/addresses/{address}', [CustomerAccountController::class, 'deleteAddress'])->name('account.addresses.delete' . $suffix);
            Route::post('/account/addresses/{address}/default/{type}', [CustomerAccountController::class, 'setDefaultAddress'])->name('account.addresses.default' . $suffix);
            Route::post('/account/support', [CustomerAccountController::class, 'storeSupportTicket'])->name('account.support.store' . $suffix);
        });
    });
};

// Register default routes (Arabic without prefix)
$registerStorefront(null);

// Register localized routes for English (/en/...)
$registerStorefront('en');

// Register localized routes for Arabic (/ar/...) for backward compatibility
$registerStorefront('ar');


