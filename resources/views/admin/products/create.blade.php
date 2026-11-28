

@extends('admin.app')
@section('content')

<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto" style="max-width:700px">
        <div class="card-body p-4">

            <h4 class="mb-4">Add Food Product</h4>

            <form action="{{ route('admin.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="e.g. Paneer Tikka">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" name="price"
                           class="form-control"
                           step="0.01" min="0"
                           value="{{ old('price') }}">
                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Food Type</label>
                    <select name="food_type" class="form-select">
                        <option value="veg"
                            @selected(old('food_type', 'veg') === 'veg')>
                            Veg
                        </option>
                        <option value="non_veg"
                            @selected(old('food_type') === 'non_veg')>
                            Non-Veg
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image"
                           class="form-control" accept="image/*">
                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Availability</label>
                    <select name="is_available" class="form-select">
                        <option value="1">Available</option>
                        <option value="0">Unavailable</option>
                    </select>
                </div>

                <button class="btn btn-primary">Save Product</button>
                <a href="{{ route('admin.products.index') }}"
                   class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
</div>
@endsection
