@extends('layouts.app')

@section('title', 'Products - VenueTickets')

@section('content')
<div class="container mx-auto px-4 py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-end mb-4">
        <div>
            <h1 class="display-6 fw-bold text-white mb-2">Products</h1>
            <p class="text-secondary mb-0">Search safe sample products used for the Web Security Technologies CRUD module.</p>
        </div>
        <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-2" role="search">
            <input name="search" value="{{ $search }}" class="form-control bg-dark text-white border-secondary" placeholder="Search code, name, model">
            <button class="btn btn-info fw-bold" type="submit">Search</button>
        </form>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-6 col-xl-4">
                <div class="glass rounded-4 h-100 overflow-hidden">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 object-fit-cover" style="height: 180px;">
                    @endif
                    <div class="p-4">
                        <div class="small text-info fw-bold text-uppercase mb-2">{{ $product->code }}</div>
                        <h2 class="h5 fw-bold text-white">{{ $product->name }}</h2>
                        <p class="text-secondary small mb-3">{{ $product->model ?: 'Standard model' }}</p>
                        <p class="text-secondary">{{ \Illuminate\Support\Str::limit($product->description, 110) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 fw-bold text-white mb-0">${{ number_format($product->price, 2) }}</span>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info btn-sm fw-bold">View</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="glass rounded-4 p-5 text-center text-secondary">No products found.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
