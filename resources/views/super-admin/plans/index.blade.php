@extends('super-admin.app')
 @section('content')
 <main class="main-content">

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Plan Management</h3>

        <a href="{{ route('super-admin.plans.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus"></i> Add New Plan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Plan</th>
                        <th>Monthly</th>
                        <th>Yearly</th>
                        <th>Products</th>
                        <th>Tables</th>
                        <th>Staff</th>
                        <th>Subscriptions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($plans as $plan)
                        <tr>
                            <td>{{ $plans->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $plan->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $plan->slug }}</small>
                            </td>

                            <td>₹{{ number_format($plan->monthly_price, 2) }}</td>
                            <td>₹{{ number_format($plan->yearly_price, 2) }}</td>
                            <td>{{ $plan->max_products }}</td>
                            <td>{{ $plan->max_tables }}</td>
                            <td>{{ $plan->max_staff }}</td>
                            <td>{{ $plan->subscriptions_count }}</td>

                            <td>
                                @if($plan->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('super-admin.plans.edit', $plan) }}"
                                       class="btn btn-sm btn-primary">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('super-admin.plans.status', $plan) }}"
                                          onsubmit="return confirm('Change this plan status?')">
                                        @csrf
                                        @method('PATCH')

                                        <button class="btn btn-sm {{ $plan->is_active ? 'btn-danger' : 'btn-success' }}">
                                            {{ $plan->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">
                                No plans found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $plans->links() }}

        </div>
    </div>

</div>
</main>
