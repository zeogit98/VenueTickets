@extends('layouts.app')

@section('title', $product->name . ' - VenueTickets')

@section('content')
<div class="container mx-auto px-4 py-5">
    <a href="{{ route('products.index') }}" class="text-info text-decoration-none fw-bold">Back to products</a>

    <div class="row g-4 align-items-start mt-2">
        <div class="col-lg-6">
            <div class="glass rounded-4 overflow-hidden">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 object-fit-cover" style="min-height: 320px;">
                @else
                    <div class="d-flex align-items-center justify-content-center text-secondary" style="min-height: 320px;">No product image</div>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass rounded-4 p-4 p-md-5">
                <div class="small text-info fw-bold text-uppercase mb-2">{{ $product->code }}</div>
                <h1 class="display-6 fw-bold text-white">{{ $product->name }}</h1>
                <p class="text-secondary">Model: {{ $product->model ?: 'Standard' }}</p>
                <p class="h3 fw-bold text-white mb-4">${{ number_format($product->price, 2) }}</p>
                <p class="text-secondary fs-5">{{ $product->description ?: 'No description available.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
