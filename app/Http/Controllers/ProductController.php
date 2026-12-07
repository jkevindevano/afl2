<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        abort_if($request->user()?->is_admin, 403);

        $categories = Category::orderBy('name')->get();
        $selectedCategory = null;
        $products = Product::with('category');

        if ($request->filled('category')) {
            $selectedCategory = Category::findOrFail($request->integer('category'));
            $products->whereBelongsTo($selectedCategory);
        }

        $search = $request->query('search', '');
        if ($search !== '') {
            $products->where('name', 'like', '%' . $search . '%');
        }

        return view('product', [
            'categories' => $categories,
            'products' => $products->get(),
            'selectedCategory' => $selectedCategory,
        ]);
    }
}
