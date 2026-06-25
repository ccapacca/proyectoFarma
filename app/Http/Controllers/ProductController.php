<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->active()->inStock();

        if ($search = $request->search) {
            $query->search($search);
        }

        if ($categoryId = $request->category) {
            $query->where('category_id', $categoryId);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->requires_prescription !== null) {
            $query->requiresPrescription((bool) $request->requires_prescription);
        }

        $sortBy = $request->get('sort', 'name');
        match($sortBy) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'rating'     => $query->orderByDesc('rating'),
            default      => $query->orderBy('name'),
        };

        $products   = $query->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        if (!$product->is_active) abort(404);

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }

    public function search(Request $request)
    {
        $term     = $request->get('q', '');
        $products = Product::active()->inStock()->search($term)->limit(10)->get(['id', 'name', 'price', 'image_url', 'requires_prescription']);

        return response()->json($products);
    }
}
