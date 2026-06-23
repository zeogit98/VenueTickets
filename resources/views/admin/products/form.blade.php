<x-admin-layout title="{{ $product ? 'Edit Product' : 'Add Product' }}">
<div class="p-8">
    <a href="{{ route('admin.products.index') }}" class="text-info text-decoration-none fw-bold">Back to products</a>
    <h1 class="text-3xl font-display font-black text-white mt-3 mb-4">{{ $product ? 'Edit Product' : 'Add Product' }}</h1>

    <form method="POST" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" class="glass rounded-4 p-4">
        @csrf
        @if($product)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label text-white" for="code">Code</label>
                <input id="code" name="code" value="{{ old('code', $product->code ?? '') }}" class="form-control bg-dark text-white border-secondary @error('code') is-invalid @enderror" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label text-white" for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $product->name ?? '') }}" class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label text-white" for="model">Model</label>
                <input id="model" name="model" value="{{ old('model', $product->model ?? '') }}" class="form-control bg-dark text-white border-secondary @error('model') is-invalid @enderror">
                @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label text-white" for="price">Price</label>
                <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '0.00') }}" class="form-control bg-dark text-white border-secondary @error('price') is-invalid @enderror" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label text-white" for="image_url">Image URL</label>
                <input id="image_url" type="url" name="image_url" value="{{ old('image_url', $product->image_url ?? '') }}" class="form-control bg-dark text-white border-secondary @error('image_url') is-invalid @enderror">
                @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label text-white" for="description">Description</label>
                <textarea id="description" name="description" rows="5" class="form-control bg-dark text-white border-secondary @error('description') is-invalid @enderror">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <button type="submit" class="btn btn-info fw-bold mt-4">{{ $product ? 'Update Product' : 'Create Product' }}</button>
    </form>
</div>
</x-admin-layout>
