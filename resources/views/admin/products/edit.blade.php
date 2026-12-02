@extends('mainlayout')

@section('title', 'Edit Produk | Findora')
@section('description', 'Ubah gambar, nama, kategori, atau deskripsi produk Findora.')

@section('main_content')

    <section class="data-section">

        <div class="data-heading">

            <span class="eyebrow">ADMIN PANEL</span>

            <h1>Edit <em>Produk.</em></h1>

            <p>Perbarui gambar atau deskripsi produk, lalu simpan perubahan.</p>

        </div>

        <div class="admin-form-card">
            @include('admin.products._form', ['product' => $product])
        </div>

    </section>

@endsection
