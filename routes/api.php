<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\RiderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| X-Laundry REST API (v1)  — consumed by the Flutter customer & rider apps
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('api.')->group(function () {

    // Public content
    Route::get('home', [ContentController::class, 'home'])->name('home');
    Route::get('settings', [ContentController::class, 'settings'])->name('settings');
    Route::get('services', [ContentController::class, 'services'])->name('services.index');
    Route::get('services/{service:slug}', [ContentController::class, 'service'])->name('services.show');
    Route::get('posts', [ContentController::class, 'posts'])->name('posts.index');
    Route::get('posts/{post:slug}', [ContentController::class, 'post'])->name('posts.show');
    Route::get('pricing', [ContentController::class, 'pricing'])->name('pricing');
    Route::get('team', [ContentController::class, 'team'])->name('team');
    Route::get('faqs', [ContentController::class, 'faqs'])->name('faqs');
    Route::get('pages/{page:slug}', [ContentController::class, 'page'])->name('pages.show');

    // Payment gateway webhooks (signature-verified, unauthenticated)
    Route::post('webhooks/paystack', [\App\Http\Controllers\Api\WebhookController::class, 'paystack'])->name('webhooks.paystack');
    Route::post('webhooks/flutterwave', [\App\Http\Controllers\Api\WebhookController::class, 'flutterwave'])->name('webhooks.flutterwave');

    // Auth — throttled to blunt credential-stuffing / brute force.
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('auth/register', [AuthController::class, 'register'])->name('auth.register');
        Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
    });

    // Authenticated (Sanctum token) — 60 req/min per user.
    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
        Route::get('auth/user', [AuthController::class, 'user'])->name('auth.user');
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        // Customer orders
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('orders/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');

        // Payments & wallet
        Route::post('orders/{order:order_number}/pay', [\App\Http\Controllers\Api\PaymentController::class, 'payOrder'])->name('orders.pay');
        Route::get('payments/{reference}/verify', [\App\Http\Controllers\Api\PaymentController::class, 'verify'])->name('payments.verify');
        Route::get('wallet', [\App\Http\Controllers\Api\PaymentController::class, 'wallet'])->name('wallet');
        Route::post('wallet/fund', [\App\Http\Controllers\Api\PaymentController::class, 'fundWallet'])->name('wallet.fund');

        // Engagement (loyalty, reviews, subscriptions)
        Route::post('loyalty/redeem', [\App\Http\Controllers\Api\EngagementController::class, 'redeemLoyalty'])->name('loyalty.redeem');
        Route::post('orders/{order:order_number}/review', [\App\Http\Controllers\Api\EngagementController::class, 'reviewOrder'])->name('orders.review');
        Route::get('subscriptions', [\App\Http\Controllers\Api\EngagementController::class, 'subscriptions'])->name('subscriptions.index');
        Route::post('subscriptions', [\App\Http\Controllers\Api\EngagementController::class, 'subscribe'])->name('subscriptions.store');

        // Rider
        Route::get('rider/orders', [RiderController::class, 'orders'])->name('rider.orders');
        Route::post('rider/orders/{order:order_number}/status', [RiderController::class, 'updateStatus'])->name('rider.status');
    });
});
