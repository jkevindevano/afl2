@extends('mainlayout')

@section('title', 'Tambah Produk | Findora')
@section('description', 'Tambahkan produk baru ke katalog Findora.')

@section('main_content')

    <section class="data-section">

        <div class="data-heading">

            <span class="eyebrow">ADMIN PANEL</span>

            <h1>Tambah <em>Produk.</em></h1>

            <p>Isi data produk, unggah gambar, dan tulis deskripsi yang menarik.</p>

        </div>

        <div class="admin-form-card">
            @include('admin.products._form', ['product' => null])
        </div>

    </section>

@endsection
