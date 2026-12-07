@extends('mainlayout')

@section('title', 'Manage Products | Findora')
@section('description', 'Admin page to add, edit, and delete Findora products.')

@section('main_content')

    <section class="data-section">

        <div class="data-heading data-heading-row">

            <div>
                <span class="eyebrow">ADMIN PANEL</span>

                <h1>Manage <em>Products.</em></h1>

                <p>Add new products, update images or descriptions, and remove products that are no longer available.</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn-primary">Add Product</a>

        </div>

        @if (session('success'))
            <p class="form-success">{{ session('success') }}</p>
        @endif

        <div class="data-table-wrap">

            <table class="data-table admin-products-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img class="admin-product-thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td class="admin-product-description">{{ Str::limit($product->description, 110) }}</td>
                            <td>
                                <div class="admin-product-actions">

                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-small">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete product {{ $product->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-small-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="data-empty">No products yet. Add your first product.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </section>

@endsection
