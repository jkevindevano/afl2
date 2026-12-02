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
        <label for="category_id">Kategori</label>

        <select name="category_id" id="category_id" class="form-input" required>
            <option value="">Pilih kategori</option>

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
        <label for="name">Nama Produk</label>

        <input
            type="text"
            name="name"
            id="name"
            class="form-input"
            value="{{ old('name', $product?->name) }}"
            placeholder="Contoh: Arsenal Varsity Jacket"
            required
        >

        @error('name')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="image">Gambar Produk</label>

        @if ($product?->image_url)
            <div class="admin-current-image">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                <span>Gambar saat ini</span>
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
            Format JPG, PNG, atau WEBP. Ukuran maksimal 4 MB.
            @if ($isEditing)
                Kosongkan jika tidak ingin mengganti gambar.
            @endif
        </span>

        @error('image')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="description">Deskripsi Produk</label>

        <textarea
            name="description"
            id="description"
            class="form-input form-textarea"
            rows="5"
            placeholder="Ceritakan bahan, ukuran, kondisi, dan detail menarik produk ini."
            required
        >{{ old('description', $product?->description) }}</textarea>

        @error('description')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="admin-form-actions">

        <button type="submit" class="form-button">
            {{ $isEditing ? 'Simpan Perubahan' : 'Tambah Produk' }}
        </button>

        <a href="{{ route('admin.products.index') }}" class="btn-secondary">
            Batal
        </a>

    </div>

</form>
