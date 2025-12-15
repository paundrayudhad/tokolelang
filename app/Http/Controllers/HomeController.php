<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $featuredProducts = Product::active()
            ->featured()
            ->with('category')
            ->limit(4)
            ->get();

        $productsQuery = Product::active()->with('category');

        if ($search) {
            $productsQuery->search($search);
        }

        $products = $productsQuery->latest()->paginate(12);

        $categories = Category::where('is_active', true)
            ->withCount('activeProducts')
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('featuredProducts', 'products', 'categories', 'search'));
    }
}
