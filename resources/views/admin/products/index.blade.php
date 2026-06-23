<x-admin-layout title="Products">
<div class="p-8">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-end mb-4">
        <div>
            <h1 class="text-3xl font-display font-black text-white">Products</h1>
            <p class="text-gray-500 mt-1">Admin-only CRUD for the lecture product module.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-info fw-bold">Add Product</a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 mb-4">
        <div class="col-md-10">
            <input name="search" value="{{ $search }}" class="form-control bg-dark text-white border-secondary" placeholder="Search products">
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-outline-info">Search</button>
        </div>
    </form>

    <div class="glass rounded-4 overflow-hidden">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Model</th>
                    <th>Price</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="fw-bold text-info">{{ $product->code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->model ?: '-' }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline-light">View</a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-info">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
</div>
</x-admin-layout>
