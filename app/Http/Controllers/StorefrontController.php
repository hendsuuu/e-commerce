<?php

namespace App\Http\Controllers;

use App\Models\Carousel;
use App\Models\Product;

class StorefrontController extends Controller
{
    public function home()
    {
        $carousels = Carousel::active()->get();
        $bestSellers = Product::active()
            ->where(function ($q) {
                $q->where('best_seller', true)
                  ->orWhere('sold_count', '>', 10);
            })
            ->orderByDesc('sold_count')
            ->limit(8)
            ->get();

        return view('storefront.home', compact('carousels', 'bestSellers'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images']);
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('storefront.product', compact('product', 'relatedProducts'));
    }
}
