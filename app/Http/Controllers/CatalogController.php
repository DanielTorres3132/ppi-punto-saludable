<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function dashboard()
    {
        if (Auth::user()->isStaff()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('catalog.index');
    }

    public function index()
    {
        $category = request('category');
        $categories = Product::query()->distinct()->orderBy('category')->pluck('category');

        $products = Product::query()
            ->where('available', true)
            ->where('stock', '>', 0)
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('catalog.index', compact('products', 'categories', 'category'));
    }

    public function show(Product $product)
    {
        abort_unless($product->available, 404);

        return view('catalog.show', compact('product'));
    }
}
