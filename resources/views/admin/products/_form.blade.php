@php($isEditing = $product !== null)

<form
    method="POST"
    action="{{ $isEditing ? route('admin.products.update', $product) : route('admin.products.store') }}"
    enctype="multipart/form-data"
    class="admin-form"
>
    @csrf

    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="form-field">
        <label for="category_id">Category</label>

        <select name="category_id" id="category_id" class="form-input" required>
            <option value="">Select a category</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('category_id')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="name">Product Name</label>

        <input
            type="text"
            name="name"
            id="name"
            class="form-input"
            value="{{ old('name', $product?->name) }}"
            placeholder="Example: Arsenal Varsity Jacket"
            required
        >

        @error('name')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="image">Product Image</label>

        @if ($product?->image_url)
            <div class="admin-current-image">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                <span>Current image</span>
            </div>
        @endif

        <input
            type="file"
            name="image"
            id="image"
            class="form-input form-file"
            accept="image/jpeg,image/png,image/webp"
            @required(! $isEditing)
        >

        <span class="form-hint">
            JPG, PNG, or WEBP format. Maximum size 4 MB.
            @if ($isEditing)
                Leave blank if you don't want to change the image.
            @endif
        </span>

        @error('image')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="description">Product Description</label>

        <textarea
            name="description"
            id="description"
            class="form-input form-textarea"
            rows="5"
            placeholder="Describe the material, size, condition, and standout details of this product."
            required
        >{{ old('description', $product?->description) }}</textarea>

        @error('description')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="admin-form-actions">

        <button type="submit" class="form-button">
            {{ $isEditing ? 'Save Changes' : 'Add Product' }}
        </button>

        <a href="{{ route('admin.products.index') }}" class="btn-secondary">
            Cancel
        </a>

    </div>

</form>
