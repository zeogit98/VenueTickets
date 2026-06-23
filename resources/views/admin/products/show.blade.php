<x-admin-layout title="Product: {{ $product->name }}">
<div class="p-8">
    <a href="{{ route('admin.products.index') }}" class="text-info text-decoration-none fw-bold">Back to products</a>

    <div class="glass rounded-4 p-4 mt-4">
        <div class="row g-4">
            <div class="col-lg-4">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded-3">
                @else
                    <div class="border border-secondary rounded-3 d-flex align-items-center justify-content-center text-secondary" style="height: 240px;">No image</div>
                @endif
            </div>
            <div class="col-lg-8">
                <div class="text-info fw-bold text-uppercase">{{ $product->code }}</div>
                <h1 class="text-3xl font-display font-black text-white mt-2">{{ $product->name }}</h1>
                <p class="text-secondary">Model: {{ $product->model ?: '-' }}</p>
                <p class="h3 text-white fw-bold">${{ number_format($product->price, 2) }}</p>
                <p class="text-secondary">{{ $product->description ?: 'No description available.' }}</p>

                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-info fw-bold">Edit Product</a>
            </div>
        </div>
    </div>
</div>
</x-admin-layout>
