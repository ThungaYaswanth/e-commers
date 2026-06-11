<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalProducts   = Product::count();
        $totalOrders     = Order::count();

        return view('backend.pages.dashboard.index', compact(
            'totalCategories',
            'totalProducts',
            'totalOrders'
        ));
    }

    public function dashboard()
    {
        return $this->index();
    }
}
