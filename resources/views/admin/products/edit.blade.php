@extends('mainlayout')

@section('title', 'Edit Product | Findora')
@section('description', 'Edit a Findora product\'s image, name, category, or description.')

@section('main_content')

    <section class="data-section">

        <div class="data-heading">

            <span class="eyebrow">ADMIN PANEL</span>

            <h1>Edit <em>Product.</em></h1>

            <p>Update the product image or description, then save your changes.</p>

        </div>

        <div class="admin-form-card">
            @include('admin.products._form', ['product' => $product])
        </div>

    </section>

@endsection
