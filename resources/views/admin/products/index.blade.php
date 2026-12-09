

@extends('admin.app')
@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Food Products</h3>
            <p class="text-muted mb-0">{{ $restaurant->name }}</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="btn btn-primary">
            + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Food Type</th>
                        <th>Availability</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>

                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}"
                                         width="55" height="55"
                                         class="rounded object-fit-cover"
                                         alt="{{ $product->name }}">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>

                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>₹{{ number_format($product->price, 2) }}</td>

                            <td>
                                @if($product->food_type === 'veg')
                                    <span class="badge bg-success">Veg</span>
                                @else
                                    <span class="badge bg-danger">Non-Veg</span>
                                @endif
                            </td>

                            <td>
                                @if($product->is_available)
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-secondary">Unavailable</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('admin.products.destroy', $product) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>

</div>
@endsection
