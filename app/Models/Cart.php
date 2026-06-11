<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public static function getCurrent()
    {
        if (Auth::check()) {
            return static::firstOrCreate(['user_id' => Auth::id()]);
        }

        $cartId = session('cart_id');
        if ($cartId) {
            $cart = static::find($cartId);
            if ($cart) {
                return $cart;
            }
        }

        $cart = static::create();
        session(['cart_id' => $cart->id]);
        return $cart;
    }
}
