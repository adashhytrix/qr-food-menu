
@extends('admin.app')
@section('content')
<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto" style="max-width:650px">
        <div class="card-body">

            <h4 class="mb-4">Edit Category</h4>

            <form action="{{ route('admin.categories.update', $category) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name', $category->name) }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>

                    @if($category->image)
                        <img src="{{ asset('storage/'.$category->image) }}"
                             width="90" height="90"
                             class="rounded object-fit-cover mb-2"
                             alt="{{ $category->name }}">
                    @else
                        <p class="text-muted">No image uploaded.</p>
                    @endif

                    <input type="file" name="image"
                           class="form-control" accept="image/*">
                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1"
                            @selected(old('status', $category->status) == 1)>
                            Active
                        </option>
                        <option value="0"
                            @selected(old('status', $category->status) == 0)>
                            Inactive
                        </option>
                    </select>
                </div>

                <button class="btn btn-primary">Update Category</button>

                <a href="{{ route('admin.categories.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>
        </div>
    </div>

</div>
@endsection
