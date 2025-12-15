<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(string $slug, Request $request)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $search = $request->get('search');

        $productsQuery = Product::active()
            ->where('category_id', $category->id);

        if ($search) {
            $productsQuery->search($search);
        }

        $products = $productsQuery->latest()->paginate(12);

        $categories = Category::where('is_active', true)
            ->withCount('activeProducts')
            ->orderBy('sort_order')
            ->get();

        return view('category.show', compact('category', 'products', 'categories', 'search'));
    }
}
