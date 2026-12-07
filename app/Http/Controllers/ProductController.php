<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Number of products shown on each catalog page.
     */
    private const PRODUCTS_PER_PAGE = 3;

    public function index(Request $request): View
    {
        abort_if($request->user()?->is_admin, 403);

        $categories = Category::orderBy('name')->get();
        $selectedCategory = null;

        // Start with every product, in a stable order.
        $productsQuery = Product::with('category')->orderBy('id');

        // Only filter the query when the visitor clicks a category.
        if ($request->filled('category')) {
            $selectedCategory = Category::findOrFail($request->integer('category'));
            $productsQuery->whereBelongsTo($selectedCategory);
        }

        $search = $request->query('search', '');
        if ($search !== '') {
            $products->where('name', 'like', '%' . $search . '%');
        }

        // Paginate after filtering so the page count matches the result.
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
