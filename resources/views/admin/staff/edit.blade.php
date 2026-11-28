
@extends('admin.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Edit Staff</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.staff.update', $staffMember->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name"
                           value="{{ old('name', $staffMember->name) }}"
                           class="form-control" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $staffMember->email) }}"
                           class="form-control" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $staffMember->phone) }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password
                        <small class="text-muted">(Leave blank to keep current)</small>
                    </label>
                    <input type="password" name="password" class="form-control">
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        @foreach(['manager' => 'Manager', 'kitchen' => 'Kitchen Staff', 'waiter' => 'Waiter'] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('role', $staffMember->role) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" @selected($staffMember->status)>Active</option>
                        <option value="0" @selected(!$staffMember->status)>Inactive</option>
                    </select>
                </div>

                <button class="btn btn-primary">Update Staff</button>

                <a href="{{ route('admin.staff.index') }}"
                   class="btn btn-secondary">Cancel</a>
            </form>

        </div>
    </div>
</div>
@endsection
