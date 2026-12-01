<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// Storefront Routes (Supports both full SPA navigation & direct SEO URLs matching aachho.com)
Route::get('/', [StorefrontController::class, 'index'])->name('home');
Route::get('/cart', [StorefrontController::class, 'index'])->name('cart');
Route::get('/search', [StorefrontController::class, 'search'])->name('search');
Route::get('/collections/{slug}', [StorefrontController::class, 'collection'])->name('collection.show');
Route::get('/collections/{collectionSlug}/products/{productSlug}', [StorefrontController::class, 'collectionProduct'])->name('collection.product.show');
Route::get('/products/{slug}', [StorefrontController::class, 'product'])->name('product.show');
Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout');
Route::get('/orders', [StorefrontController::class, 'orders'])->name('orders');
Route::get('/track-order', [StorefrontController::class, 'orders'])->name('track.order');
Route::get('/delivery', [StorefrontController::class, 'delivery'])->name('delivery');
Route::get('/account', [StorefrontController::class, 'account'])->name('account');
Route::get('/login', [StorefrontController::class, 'account'])->name('login');
Route::get('/categories', [StorefrontController::class, 'categoriesView'])->name('categories.view');
Route::get('/pages/{slug}', [StorefrontController::class, 'page'])->name('page.show');
Route::get('/policies/{slug}', [StorefrontController::class, 'policy'])->name('policy.show');

// Storefront JSON APIs for SQLite Persistence, Mobile App Auth & Razorpay / Courier API Integration
Route::post('/api/auth/login', [StorefrontController::class, 'login'])->name('api.auth.login');
Route::post('/api/auth/register', [StorefrontController::class, 'register'])->name('api.auth.register');
Route::post('/api/auth/logout', [StorefrontController::class, 'logout'])->name('api.auth.logout');
Route::post('/api/auth/profile', [StorefrontController::class, 'updateProfile'])->name('api.auth.profile');
Route::post('/api/orders/exchange', [StorefrontController::class, 'requestExchange'])->name('api.order.exchange');
Route::post('/api/checkout/razorpay-order', [StorefrontController::class, 'createRazorpayOrder'])->name('api.razorpay.order');
Route::post('/api/checkout/place-order', [StorefrontController::class, 'placeOrder'])->name('api.order.place');
Route::get('/api/orders/track', [StorefrontController::class, 'trackOrder'])->name('api.order.track');
Route::post('/api/reviews', [StorefrontController::class, 'storeReview'])->name('api.reviews.store');

// Comprehensive Admin Dashboard & Full A-to-Z CMS Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/integrations/razorpay', [AdminController::class, 'saveRazorpayIntegration'])->name('integrations.razorpay');
    Route::post('/integrations/delivery-api', [AdminController::class, 'saveDeliveryApiIntegration'])->name('integrations.delivery');
    Route::post('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
    Route::delete('/orders/{order}', [AdminController::class, 'deleteOrder'])->name('orders.delete');
    Route::post('/products', [AdminController::class, 'saveProduct'])->name('products.save');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/categories', [AdminController::class, 'saveCategory'])->name('categories.save');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    Route::post('/sections', [AdminController::class, 'saveSection'])->name('sections.save');
    Route::delete('/sections/{section}', [AdminController::class, 'deleteSection'])->name('sections.delete');
    Route::post('/delivery-methods', [AdminController::class, 'saveDeliveryMethod'])->name('delivery.save');
    Route::delete('/delivery-methods/{deliveryMethod}', [AdminController::class, 'deleteDeliveryMethod'])->name('delivery.delete');
    Route::post('/payment-methods', [AdminController::class, 'savePaymentMethod'])->name('payments.save');
    Route::delete('/payment-methods/{paymentMethod}', [AdminController::class, 'deletePaymentMethod'])->name('payments.delete');
    Route::post('/coupons', [AdminController::class, 'saveCoupon'])->name('coupons.save');
    Route::delete('/coupons/{coupon}', [AdminController::class, 'deleteCoupon'])->name('coupons.delete');
    Route::post('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');
});
