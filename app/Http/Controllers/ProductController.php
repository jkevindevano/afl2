<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private const PRODUCTS_PER_PAGE = 3;

    public function index(Request $request): View
    {
        abort_if($request->user()?->is_admin, 403);

        $categories = Category::orderBy('name')->get();
        $selectedCategory = null;

        $productsQuery = Product::with('category')->orderBy('id');

        if ($request->filled('category')) {
            $selectedCategory = Category::findOrFail($request->integer('category'));
            $productsQuery->whereBelongsTo($selectedCategory);
        }

        $search = $request->query('search', '');
        if ($search !== '') {
            $productsQuery->where('name', 'like', '%'.$search.'%');
        }

        $products = $productsQuery
            ->paginate(self::PRODUCTS_PER_PAGE)
            ->withQueryString();

        return view('product', [
            'categories' => $categories,
            'products' => $products,
            'selectedCategory' => $selectedCategory,
        ]);
    }
}
