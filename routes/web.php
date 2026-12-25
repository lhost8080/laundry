<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketing site
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home/{variant}', [HomeController::class, 'variant'])->name('home.variant');

Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');

Route::get('/team', [TeamController::class, 'index'])->name('team.index');
Route::get('/team/{teamMember:slug}', [TeamController::class, 'show'])->name('team.show');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{post:slug}/comment', [BlogController::class, 'comment'])->name('blog.comment');

// Shop (module-gated inside the controller/menu)
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/shop/{product:slug}/add', [ShopController::class, 'addToCart'])->name('cart.add');
Route::post('/shop/{product:slug}/wishlist', [ShopController::class, 'toggleWishlist'])->name('wishlist.toggle');
Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
Route::post('/cart', [ShopController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart/{product:slug}', [ShopController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/wishlist', [ShopController::class, 'wishlist'])->name('wishlist');
Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [ShopController::class, 'placeOrder'])->name('checkout.place');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribe');
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Public order tracking (by order number)
Route::get('/track', [\App\Http\Controllers\OrderTrackController::class, 'form'])->name('order.track.form');
Route::get('/track/{order:order_number}', [\App\Http\Controllers\OrderTrackController::class, 'show'])->name('order.track');

// Generic CMS pages (privacy, terms, careers, ...) — keep last so it doesn't shadow named routes.
Route::get('/p/{page:slug}', [PageController::class, 'show'])->name('pages.show');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
