@extends('mainlayout')

@section('title', 'Add Product | Findora')
@section('description', 'Add a new product to the Findora catalog.')

@section('main_content')

    <section class="data-section">

        <div class="data-heading">

            <span class="eyebrow">ADMIN PANEL</span>

            <h1>Add <em>Product.</em></h1>

            <p>Fill in the product details, upload an image, and write an engaging description.</p>

        </div>

        <div class="admin-form-card">
            @include('admin.products._form', ['product' => null])
        </div>

    </section>

@endsection
