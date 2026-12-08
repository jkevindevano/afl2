<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
            'product' => null,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $productData = $request->validated();

        $productData['image'] = $this->storeImage($request->file('image'));

        Product::create($productData);

        return $this->redirectToProductList('Product added successfully.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'categories' => Category::orderBy('name')->get(),
            'product' => $product,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $productData = $request->validated();
        $hasNewImage = $request->hasFile('image');
        $oldImage = $product->image;

        if ($hasNewImage) {
            $productData['image'] = $this->storeImage($request->file('image'));
        }

        $product->update($productData);

        if ($hasNewImage) {
            $this->deleteImage($oldImage);
        }

        return $this->redirectToProductList('Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->image;

        $product->delete();
        $this->deleteImage($image);

        return $this->redirectToProductList('Product deleted successfully.');
    }

    private function storeImage(UploadedFile $image): string
    {
        return $image->store('products', 'public');
    }

    private function deleteImage(string $image): void
    {
        if (str_starts_with($image, 'products/')) {
            Storage::disk('public')->delete($image);
        }
    }

    private function redirectToProductList(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.products.index')
            ->with('success', $message);
    }
}
