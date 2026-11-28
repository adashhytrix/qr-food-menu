
@extends('admin.app')
@section('content')
<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto" style="max-width:650px">
        <div class="card-header bg-white py-3">
            <h4 class="mb-0">Add Category</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.categories.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="e.g. Breakfast">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Category Image</label>
                    <input type="file" name="image"
                           class="form-control" accept="image/*">
                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <button class="btn btn-primary">Save Category</button>

                <a href="{{ route('admin.categories.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>
        </div>
    </div>

</div>
@endsection