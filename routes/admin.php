<?php

use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\CounterController;
use App\Http\Controllers\Admin\DeliveryZoneController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PricingPlanController;
use App\Http\Controllers\Admin\ProcessStepController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Config-driven CRUD resources (share the generic ResourceController engine).
    $resources = [
        'sliders' => SliderController::class,
        'services' => ServiceController::class,
        'service-categories' => ServiceCategoryController::class,
        'pricing-plans' => PricingPlanController::class,
        'features' => FeatureController::class,
        'process-steps' => ProcessStepController::class,
        'counters' => CounterController::class,
        'team' => TeamController::class,
        'testimonials' => TestimonialController::class,
        'faqs' => FaqController::class,
        'galleries' => GalleryController::class,
        'partners' => PartnerController::class,
        'posts' => PostController::class,
        'blog-categories' => BlogCategoryController::class,
        'pages' => PageController::class,
    ];

    foreach ($resources as $slug => $controller) {
        Route::post("$slug/{id}/toggle", [$controller, 'toggle'])->name("$slug.toggle");
        Route::resource($slug, $controller)->except('show')->parameters([$slug => 'id']);
    }

    // Orders (operational core)
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order:order_number}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('orders/{order:order_number}/rider', [OrderController::class, 'assignRider'])->name('orders.rider');
    Route::post('orders/{order:order_number}/payment', [OrderController::class, 'updatePayment'])->name('orders.payment');

    // Reviews & subscriptions
    Route::get('reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/toggle', [\App\Http\Controllers\Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('reviews/{review}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('subscriptions', [\App\Http\Controllers\Admin\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('subscriptions/{subscription}/cancel', [\App\Http\Controllers\Admin\SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');

    // Payments
    Route::get('payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments/{payment}/confirm', [\App\Http\Controllers\Admin\PaymentController::class, 'confirm'])->name('payments.confirm');
    Route::post('wallet/adjust', [\App\Http\Controllers\Admin\PaymentController::class, 'adjustWallet'])->name('wallet.adjust');

    // Branches & delivery zones
    foreach ([
        'branches' => BranchController::class,
        'delivery-zones' => DeliveryZoneController::class,
    ] as $slug => $controller) {
        Route::post("$slug/{id}/toggle", [$controller, 'toggle'])->name("$slug.toggle");
        Route::resource($slug, $controller)->except('show')->parameters([$slug => 'id']);
    }

    // Inventory, CRM & shop resources (generic CRUD engine)
    foreach ([
        'inventory' => \App\Http\Controllers\Admin\InventoryItemController::class,
        'suppliers' => \App\Http\Controllers\Admin\SupplierController::class,
        'leads' => \App\Http\Controllers\Admin\LeadController::class,
        'complaints' => \App\Http\Controllers\Admin\ComplaintController::class,
        'products' => \App\Http\Controllers\Admin\ProductController::class,
        'product-categories' => \App\Http\Controllers\Admin\ProductCategoryController::class,
    ] as $slug => $controller) {
        Route::post("$slug/{id}/toggle", [$controller, 'toggle'])->name("$slug.toggle");
        Route::resource($slug, $controller)->except('show')->parameters([$slug => 'id']);
    }
    Route::post('inventory/{id}/adjust', [\App\Http\Controllers\Admin\InventoryItemController::class, 'adjust'])->name('inventory.adjust');

    // Shop orders
    Route::get('shop-orders', [\App\Http\Controllers\Admin\ShopOrderController::class, 'index'])->name('shop-orders.index');
    Route::get('shop-orders/{shopOrder:order_number}', [\App\Http\Controllers\Admin\ShopOrderController::class, 'show'])->name('shop-orders.show');
    Route::post('shop-orders/{shopOrder:order_number}/status', [\App\Http\Controllers\Admin\ShopOrderController::class, 'updateStatus'])->name('shop-orders.status');

    // Reports
    Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/orders.csv', [\App\Http\Controllers\Admin\ReportController::class, 'exportOrders'])->name('reports.orders.csv');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    // Modules (feature toggles)
    Route::get('modules', [ModuleController::class, 'index'])->name('modules.index');
    Route::post('modules/{module}/toggle', [ModuleController::class, 'toggle'])->name('modules.toggle');

    // Menus
    Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
    Route::get('menus/{menu}', [MenuController::class, 'show'])->name('menus.show');
    Route::post('menus/{menu}/items', [MenuController::class, 'storeItem'])->name('menus.items.store');
    Route::put('menu-items/{item}', [MenuController::class, 'updateItem'])->name('menus.items.update');
    Route::delete('menu-items/{item}', [MenuController::class, 'destroyItem'])->name('menus.items.destroy');

    // Messages & subscribers
    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
    Route::delete('subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');

    // Users & staff
    Route::resource('users', UserController::class)->except('show');
});
