
@extends('admin.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between mb-4">
        <h3>Staff Management</h3>

        <a href="{{ route('admin.staff.create') }}"
           class="btn btn-primary">
            + Add Staff
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($staff as $member)
                        <tr>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ ucfirst($member->role) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $member->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $member->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.staff.edit', $member->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.staff.destroy', $member->id) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this staff member?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No staff members found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $staff->links() }}

        </div>
    </div>
</div>
@endsection
