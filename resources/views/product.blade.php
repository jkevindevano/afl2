@extends('mainlayout')

@section('title', 'Product | Findora')
@section('description', 'Koleksi produk pilihan Findora. Tanya stok dan harga lewat WhatsApp.')

@section('main_content')

    <section class="intro-section">

        <span class="eyebrow">FINDORA COLLECTION</span>

        <h2>Discover <em>Our Products.</em></h2>

        <p>
            Visit our Instagram for the latest collection
            and personal shopping updates.
        </p>

        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="btn-primary">
            Visit Our Instagram
        </a>

    </section>

    <section class="product-section" id="catalog">

        <nav class="product-filters" aria-label="Filter produk berdasarkan kategori">

            <a href="{{ route('product').'#catalog' }}" @class(['product-filter', 'active' => $selectedCategory === null])>
                All Product
            </a>

            @foreach ($categories as $category)
                <a
                    href="{{ route('product', ['category' => $category->id]).'#catalog' }}"
                    @class(['product-filter', 'active' => $selectedCategory?->id === $category->id])
                >
                    {{ $category->name }}
                </a>
            @endforeach

        </nav>

        <form action="{{ route('product') }}#catalog" method="GET" class="product-search" style="margin: 20px 0; display: flex; gap: 8px; justify-content: center;">
            @if ($selectedCategory)
                <input type="hidden" name="category" value="{{ $selectedCategory->id }}">
            @endif

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama produk..."
                style="padding: 8px 12px; width: 250px;"
            >

            <button type="submit" class="btn-primary">Search</button>

            @if (request('search'))
                <a href="{{ route('product', $selectedCategory ? ['category' => $selectedCategory->id] : []) }}#catalog" style="align-self: center;">
                    Reset
                </a>
            @endif
        </form>

        <div class="product-grid">
            @foreach ($products as $product)
                <div class="product-card">

                    <div class="product-image">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    </div>

                    <div class="product-info">
                        <span class="product-category">{{ $product->category->name }}</span>

                        <h3>{{ $product->name }}</h3>

                        <p>{{ $product->description }}</p>

                        <a href="{{ $product->whatsappLink() }}" target="_blank" rel="noopener noreferrer" class="product-link">
                            Ask via WhatsApp
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

        @if ($products->isEmpty())
            <p class="product-empty">Belum ada produk pada kategori ini.</p>
        @endif

        <p class="product-note">
            Can't find what you're looking for? We take orders by request.
            See our latest finds on
            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer">Instagram</a>.
        </p>

    </section>

@endsection
