<?php

use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('index');

Route::get('/about-us', [FrontendController::class, 'aboutUs'])->name('about.us');
Route::get('/brands', [FrontendController::class, 'brands'])->name('brands');
Route::get('/brands-v2', [FrontendController::class, 'brandsv2'])->name('brands.v2');
Route::get('/contact-1', [FrontendController::class, 'contact1'])->name('contact.1');
Route::get('/contact-2', [FrontendController::class, 'contact2'])->name('contact.2');
Route::get('/faq-1', [FrontendController::class, 'faq1'])->name('faq.1');
Route::get('/our-store', [FrontendController::class, 'ourstore'])->name('our.store');
Route::get('/store-locations', [FrontendController::class, 'storeLocations'])->name('store.locations');
Route::get('/timeline', [FrontendController::class, 'timeline'])->name('timeline');

Route::get('/view-cart', [CartController::class, 'index'])->name('view.cart');

Route::get('/payment-confirmation', [FrontendController::class, 'paymentconfirmation'])->name('payment.confirmation');
Route::get('/payment-failure', [FrontendController::class, 'paymentfailure'])->name('payment.failure');

Route::get('/my-account', [FrontendController::class, 'myacount'])->name('my.account');
Route::get('/my-account-orders', [FrontendController::class, 'myaccountorders'])->name('my.account.orders');
Route::get('/my-account-orders-details/{order}', [FrontendController::class, 'myaccountordersdetails'])->name('my.account.orders.details');
Route::get('/my-account-wishlist', [FrontendController::class, 'myaccountwishlist'])->name('my.account.wishlist');
Route::get('/my-account-address', [FrontendController::class, 'myaccountaddress'])->name('my.account.address');
Route::get('/my-account-edit', [FrontendController::class, 'myaccountedit'])->name('my.account.edit');

Route::get('/icons', [FrontendController::class, 'icons'])->name('icons');
Route::get('/404', [FrontendController::class, 'notfound'])->name('notfound');

Route::get('/wishlist-page', [FrontendController::class, 'wishlist'])->name('wishlist');
Route::get('/shopping-cart', [FrontendController::class, 'shoppingcart'])->name('shopping.cart');

Route::get('/product/{slug?}', [FrontendController::class, 'productdetails'])
    ->name('product.details');

Route::get('/compare', [FrontendController::class, 'compare'])->name('compare');
Route::get('/shop-default', [FrontendController::class, 'shopdefault'])->name('shop.default');
Route::get('/shop-collection', [FrontendController::class, 'shopcollection'])->name('shop.collection');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login-store', [AuthController::class, 'loginStore'])->name('admin.loginstore');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register-store', [AuthController::class, 'registerStore'])->name('admin.registerstore');
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add');

Route::post('/cart/remove', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::post('/cart/update', [CartController::class, 'update'])
    ->name('cart.update');

Route::middleware('auth')->group(function () {

    Route::get('/checkout', [FrontendController::class, 'checkout'])
        ->name('checkout');

    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->names('categories');
    Route::resource('products', ProductController::class)->names('products');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');


    Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('place.order');

    Route::post('/razorpay/payment', [OrderController::class, 'razorpayPayment'])->name('razorpay.payment');

    Route::post('/address/store', [AddressController::class, 'store'])->name('address.store');

    Route::put('/address/update/{address}', [AddressController::class, 'update'])->name('address.update');

    Route::delete('/address/delete/{address}', [AddressController::class, 'destroy'])->name('address.delete');

    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my.orders');

    Route::get('/admin/orders', [OrderController::class, 'adminOrders'])->name('admin.orders');

    Route::post('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.status');

    Route::post('/review/store', [ReviewController::class, 'store'])
        ->name('review.store');
});
