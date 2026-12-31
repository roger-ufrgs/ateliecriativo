<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->validate([
            'category' => ['nullable', 'string', 'max:160'],
        ])['category'] ?? null;

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->with('category')
            ->active()
            ->whereHas('category', function ($query) use ($category) {
                $query->where('is_active', true);

                if ($category) {
                    $query->where('slug', $category);
                }
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('products.index', compact(
            'products',
            'categories'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->with('category')
            ->active()
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->where('slug', $slug)
            ->firstOrFail();

        return view('products.show', compact('product'));
    }
}
