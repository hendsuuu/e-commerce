<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $totalCategories = Category::count();
        $bestSellers = Product::where('best_seller', true)->count();

        return view('admin.dashboard', compact(
            'totalProducts', 'activeProducts', 'totalCategories', 'bestSellers'
        ));
    }
}
