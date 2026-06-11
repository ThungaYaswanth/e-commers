<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;

class WishlistController extends Controller
{

    public function index()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('frontend.pages.wishlist', compact('wishlists'));
    }

    public function store(Request $request, $productId)
    {
        if (!auth()->check()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        $wish = Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $productId,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Product added to wishlist successfully!']);
        }

        return back()->with('success', 'Product added to wishlist successfully!');
    }

    public function destroy(Request $request, $id)
    {
        if (!auth()->check()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        Wishlist::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Product removed from wishlist successfully!']);
        }

        return back()->with('success', 'Product removed from wishlist successfully!');
    }
}

