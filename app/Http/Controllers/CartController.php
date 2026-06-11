<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::getCurrent();
        $cart->load('items.product');

        return view('frontend.pages.shopping-cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->input('quantity', 1);

        if ($product->stock <= 0) {
            return back()->with('error', 'This product is out of stock.');
        }

        $cart = Cart::getCurrent();

        $item = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        $currentCartQuantity = $item ? $item->quantity : 0;
        $newTotalQuantity = $currentCartQuantity + $quantity;

        if ($newTotalQuantity > $product->stock) {
            return back()->with('error', 'Only ' . $product->stock . ' stock available.');
        }

        if ($item) {
            $item->update([
                'quantity' => $newTotalQuantity,
                'price' => $product->sale_price,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->sale_price,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product successfully added to cart.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => 'required|integer|exists:cart_items,id',
        ]);

        $cart = Cart::getCurrent();

        $item = $cart->items()
            ->where('id', $request->item_id)
            ->first();

        if ($item) {
            $item->delete();
        }

        return redirect()
            ->back()
            ->with('success', 'Item successfully removed from cart.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|integer|exists:cart_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::getCurrent();

        $item = $cart->items()
            ->with('product')
            ->where('id', $request->item_id)
            ->first();

        if (!$item) {
            return back()->with('error', 'Cart item not found.');
        }

        if (!$item->product) {
            return back()->with('error', 'Product not found.');
        }

        if ($request->quantity > $item->product->stock) {
            return back()->with('error', 'Only ' . $item->product->stock . ' stock available.');
        }

        $item->update([
            'quantity' => $request->quantity,
            'price' => $item->product->sale_price,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Cart successfully updated.');
    }
}