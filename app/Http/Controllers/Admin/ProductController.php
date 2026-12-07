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
    /**
     * Display a list of products.
     */
    public function index(): View
    {
        $products = Product::with('category')->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a product.
     */
    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
            'product' => null,
        ]);
    }

    /**
     * Save a new product.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $productData = $request->validated();

        // Save the uploaded image and store its path in the product data.
        $productData['image'] = $this->storeImage($request->file('image'));

        Product::create($productData);

        return $this->redirectToProductList('Product added successfully.');
    }

    /**
     * Show the form for editing a product.
     */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'categories' => Category::orderBy('name')->get(),
            'product' => $product,
        ]);
    }

    /**
     * Save changes to an existing product.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $productData = $request->validated();
        $hasNewImage = $request->hasFile('image');
        $oldImage = $product->image;

        if ($hasNewImage) {
            $productData['image'] = $this->storeImage($request->file('image'));
        }

        $product->update($productData);

        // Delete the old image only after the product was updated successfully.
        if ($hasNewImage) {
            $this->deleteImage($oldImage);
        }

        return $this->redirectToProductList('Product updated successfully.');
    }

    /**
     * Delete a product and its uploaded image.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->image;

        $product->delete();
        $this->deleteImage($image);

        return $this->redirectToProductList('Product deleted successfully.');
    }

    /**
     * Store an uploaded image in the public disk.
     */
    private function storeImage(UploadedFile $image): string
    {
        return $image->store('products', 'public');
    }

    /**
     * Delete an uploaded image, but leave the seeded images untouched.
     */
    private function deleteImage(string $image): void
    {
        if (str_starts_with($image, 'products/')) {
            Storage::disk('public')->delete($image);
        }
    }

    /**
     * Redirect back to the product list with a success message.
     */
    private function redirectToProductList(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.products.index')
            ->with('success', $message);
    }
}
