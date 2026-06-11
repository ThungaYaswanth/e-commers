<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Wishlist;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {

            $cart = Cart::getCurrent();

            $cartItemCount = $cart
                ? $cart->items()->sum('quantity')
                : 0;

            $wishlistCount = auth()->check()
                ? Wishlist::where('user_id', auth()->id())->count()
                : 0;

            $view->with([
                'cartItemCount' => $cartItemCount,
                'wishlistCount' => $wishlistCount,
            ]);
        });
    }
}
