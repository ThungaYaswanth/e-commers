<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Address;
use App\Mail\OrderSuccessMail;
use App\Mail\AdminOrderMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;
use Exception;

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|in:cod,razorpay',
            'note' => 'nullable|string|max:1000',
        ]);

        $savedAddress = Address::where('id', $request->address_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $cart = Cart::getCurrent();
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return back()->with('error', 'Your cart is empty');
        }

        $total = 0;

        foreach ($cart->items as $item) {
            if (!$item->product) {
                return back()->with('error', 'Product not found.');
            }

            if ($item->quantity > $item->product->stock) {
                return back()->with(
                    'error',
                    'Only ' . $item->product->stock . ' stock available for ' . $item->product->name
                );
            }

            $total += $item->price * $item->quantity;
        }

        $nameParts = explode(' ', $savedAddress->name, 2);

        $order = Order::create([
            'user_id' => auth()->id(),
            'address_id' => $savedAddress->id,
            'order_number' => 'ORD' . time(),

            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? '',

            'email' => $savedAddress->email ?? auth()->user()->email,
            'phone' => $savedAddress->phone,

            'address' => $savedAddress->address,
            'city' => $savedAddress->city,
            'pincode' => $savedAddress->pincode,
            'country' => 'India',
            'note' => $request->note,

            'total_amount' => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method == 'razorpay' ? 'unpaid' : 'pending',
            'status' => 'pending',
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->price * $item->quantity,
            ]);
        }

        if ($request->payment_method == 'razorpay') {
            try {
                $api = new Api(
                    config('services.razorpay.key'),
                    config('services.razorpay.secret')
                );

                $razorpayOrder = $api->order->create([
                    'receipt' => $order->order_number,
                    'amount' => (int) ($total * 100),
                    'currency' => 'INR',
                ]);

                $order->update([
                    'razorpay_order_id' => $razorpayOrder['id'],
                ]);

                return response()->json([
                    'success' => true,
                    'key' => config('services.razorpay.key'),
                    'amount' => (int) ($total * 100),
                    'order_id' => $order->id,
                    'razorpay_order_id' => $razorpayOrder['id'],
                    'name' => $savedAddress->name,
                    'email' => $savedAddress->email ?? auth()->user()->email,
                    'phone' => $savedAddress->phone,
                ]);

            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 500);
            }
        }

        $order->load('items.product');

        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->decrement('stock', $item->quantity);
            }
        }

        Mail::to($order->email)->send(new OrderSuccessMail($order));

        if (env('ADMIN_MAIL')) {
            Mail::to(env('ADMIN_MAIL'))->send(new AdminOrderMail($order));
        }

        $cart->items()->delete();

        return redirect()
            ->route('my.account.orders')
            ->with('success', 'Order placed successfully!');
    }

    public function razorpayPayment(Request $request)
    {
        try {
            $order = Order::with('items.product')->findOrFail($request->order_id);

            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            foreach ($order->items as $item) {
                if (!$item->product) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Product not found.',
                    ], 404);
                }

                if ($item->quantity > $item->product->stock) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Only ' . $item->product->stock . ' stock available for ' . $item->product->name,
                    ], 422);
                }
            }

            foreach ($order->items as $item) {
                $item->product->decrement('stock', $item->quantity);
            }

            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            Mail::to($order->email)->send(new OrderSuccessMail($order));

            if (env('ADMIN_MAIL')) {
                Mail::to(env('ADMIN_MAIL'))->send(new AdminOrderMail($order));
            }

            $cart = Cart::getCurrent();
            $cart->items()->delete();

            return response()->json([
                'success' => true,
                'redirect_url' => route('my.account.orders'),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function myOrders()
    {
        $orders = Order::with('items.product', 'addressBook')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('frontend.pages.my-orders', compact('orders'));
    }

    public function trackOrder(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product', 'addressBook');

        return view('frontend.pages.order-tracking', compact('order'));
    }

    public function adminOrders()
    {
        $orders = Order::with('items.product', 'user', 'addressBook')
            ->latest()
            ->get();

        return view('backend.pages.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,out_for_delivery,delivered,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Order status updated successfully');
    }
}