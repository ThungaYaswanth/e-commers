<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\Address;
use App\Models\Review;

class FrontendController extends Controller
{
    public function index()
    {
        $bestSellers = Product::with('category')
            ->withSum('orderItems', 'quantity')
            ->orderByDesc('order_items_sum_quantity')
            ->take(12)
            ->get();

        // ⭐ ADD THIS
        $reviews = Review::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('frontend.pages.index', compact('bestSellers', 'reviews'));
    }
    public function aboutUs()
    {
        return view('frontend.pages.about-us');
    }
    public function brands()
    {
        return view('frontend.pages.brands');
    }
    public function brandsv2()
    {
        return view('frontend.pages.brands-v2');
    }
    public function contact1()
    {
        return view('frontend.pages.contact-1');
    }
    public function contact2()
    {
        return view('frontend.pages.contact-2');
    }
    public function faq1()
    {
        return view('frontend.pages.faq-1');
    }
    public function ourstore()
    {
        return view('frontend.pages.our-store');
    }
    public function storeLocations()
    {
        return view('frontend.pages.store-locations');
    }
    public function timeline()
    {
        return view('frontend.pages.timeline');
    }
    public function viewcart()
    {
        return view('frontend.pages.view-cart');
    }


    public function paymentconfirmation()
    {
        return view('frontend.pages.payment-confirmation');
    }
    public function paymentfailure()
    {
        return view('frontend.pages.payment-failure');
    }
    public function myacount()
    {
        return view('frontend.pages.accounts.my-account');
    }
    public function checkout()
    {
        $cart = Cart::getCurrent();

        $cart->load('items.product');

        $addresses = Address::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('frontend.pages.checkout', compact(
            'cart',
            'addresses'
        ));
    }

    public function myaccountorders()
    {
        $orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('frontend.pages.accounts.my-account-orders', compact('orders'));
    }
    public function myaccountordersdetails(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(
            'items.product',
            'addressBook'
        );

        return view(
            'frontend.pages.accounts.my-account-orders-details',
            compact('order')
        );
    }


    public function myaccountwishlist()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('frontend.pages.accounts.my-account-wishlist', compact('wishlists'));
    }
    public function myaccountaddress()
    {
        return view('frontend.pages.accounts.my-account-address');
    }
    public function myaccountedit()
    {
        return view('frontend.pages.accounts.my-account-edit');
    }
    public function icons()
    {
        return view('frontend.pages.icons');
    }
    public function notfound()
    {
        return view('frontend.pages.404');
    }
    public function wishlist()
    {
        return view('frontend.pages.wishlist');
    }
    public function shoppingcart()
    {
        $cart = Cart::getCurrent();
        $cart->load('items.product');
        return view('frontend.pages.shopping-cart', compact('cart'));
    }
    public function productdetails($slug = null)
    {
        if (! $slug) {
            return redirect()->route('shop.default');
        }

        $product = Product::where('slug', $slug)->firstOrFail();

        return view('frontend.pages.product-details', compact('product'));
    }



    public function compare()
    {
        return view('frontend.pages.compare');
    }
    public function shopdefault()
    {
        $products = Product::latest()->get();

        return view('frontend.pages.shop-default', compact('products'));
    }

    public function shopcollection()
    {
        return view('frontend.pages.shop-collection');
    }
}
