
@extends('admin.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Add New Staff</h3>
   
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Plan Limit!</strong>
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.staff.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           class="form-control" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           class="form-control" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone"
                           value="{{ old('phone') }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control" required>
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Staff Role</label>
                    <select name="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="manager">Manager</option>
                        <option value="kitchen">Kitchen Staff</option>
                        <option value="waiter">Waiter</option>
                    </select>
                </div>

                <button class="btn btn-primary">Create Staff</button>

                <a href="{{ route('admin.staff.index') }}"
                   class="btn btn-secondary">Cancel</a>
            </form>

        </div>
    </div>
</div>
@endsection
