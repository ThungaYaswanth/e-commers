<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'order_id' => $request->order_id,
            'product_id' => $request->product_id ?? null,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'customer_name' => auth()->user()->name,
            'customer_location' => 'India',
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }
}
