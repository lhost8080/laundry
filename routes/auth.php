<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Customer\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication & customer portal
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')->name('verification.send');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Customer portal — requires a verified email address.
    Route::prefix('account')->name('customer.')->middleware('verified')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');
        Route::get('/orders/{order:order_number}', [DashboardController::class, 'showOrder'])->name('orders.show');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [DashboardController::class, 'updatePassword'])->name('password.update');

        // Address book
        Route::get('/addresses', [\App\Http\Controllers\Customer\AddressController::class, 'index'])->name('addresses');
        Route::post('/addresses', [\App\Http\Controllers\Customer\AddressController::class, 'store'])->name('addresses.store');
        Route::put('/addresses/{address}', [\App\Http\Controllers\Customer\AddressController::class, 'update'])->name('addresses.update');
        Route::delete('/addresses/{address}', [\App\Http\Controllers\Customer\AddressController::class, 'destroy'])->name('addresses.destroy');
        Route::post('/addresses/{address}/default', [\App\Http\Controllers\Customer\AddressController::class, 'setDefault'])->name('addresses.default');
    });

    // PDF receipt/invoice (owner or staff)
    Route::get('/orders/{order:order_number}/receipt', [\App\Http\Controllers\InvoiceController::class, 'order'])->name('order.receipt');

    // Reviews, loyalty & subscriptions
    Route::post('/account/orders/{order:order_number}/review', [\App\Http\Controllers\ReviewController::class, 'store'])->name('order.review');
    Route::post('/account/loyalty/redeem', [\App\Http\Controllers\LoyaltyController::class, 'redeem'])->name('customer.loyalty.redeem');
    Route::get('/account/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('customer.subscriptions');
    Route::post('/account/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'store'])->name('customer.subscriptions.store');
    Route::post('/account/subscriptions/{subscription}/cancel', [\App\Http\Controllers\SubscriptionController::class, 'cancel'])->name('customer.subscriptions.cancel');

    // Payments & wallet
    Route::get('/orders/{order:order_number}/pay', [\App\Http\Controllers\PaymentController::class, 'pay'])->name('order.pay');
    Route::post('/orders/{order:order_number}/pay', [\App\Http\Controllers\PaymentController::class, 'process'])->name('order.pay.process');
    Route::get('/payment/callback', [\App\Http\Controllers\PaymentController::class, 'callback'])->name('payment.callback');
    Route::get('/account/wallet', [\App\Http\Controllers\WalletController::class, 'index'])->name('customer.wallet');
    Route::post('/account/wallet/fund', [\App\Http\Controllers\WalletController::class, 'fund'])->name('customer.wallet.fund');

    // Rider portal
    Route::prefix('rider')->name('rider.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Rider\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders/{order:order_number}', [\App\Http\Controllers\Rider\DashboardController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order:order_number}/status', [\App\Http\Controllers\Rider\DashboardController::class, 'updateStatus'])->name('orders.status');
    });
});
