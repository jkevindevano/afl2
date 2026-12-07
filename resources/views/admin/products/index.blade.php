@extends('mainlayout')

@section('title', 'Kelola Produk | Findora')
@section('description', 'Halaman admin untuk menambah, mengubah, dan menghapus produk Findora.')

@section('main_content')

    <section class="data-section">

        <div class="data-heading data-heading-row">

            <div>
                <span class="eyebrow">ADMIN PANEL</span>

                <h1>Kelola <em>Produk.</em></h1>

                <p>Tambahkan produk baru, ubah gambar atau deskripsi, dan hapus produk yang sudah tidak tersedia.</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn-primary">Tambah Produk</a>

        </div>

        @if (session('success'))
            <p class="form-success">{{ session('success') }}</p>
        @endif

        <div class="data-table-wrap">

            <table class="data-table admin-products-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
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

                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-small-danger">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="data-empty">Belum ada produk. Tambahkan produk pertama kamu.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </section>

@endsection
