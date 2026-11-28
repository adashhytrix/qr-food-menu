
@extends('super-admin.app')

@section('content')
<main class="main-content flex-grow-1">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Subscription Management</h4>
        <a href="{{ route('super-admin.subscriptions.create') }}"
           class="btn btn-primary">
            Assign Subscription
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Restaurant</th>
                        <th>Plan</th>
                        <th>Billing</th>
                        <th>Amount</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subscriptions as $subscription)
                        <tr>
                            <td>{{ $subscription->restaurant->name }}</td>
                            <td>{{ $subscription->plan->name }}</td>
                            <td>{{ ucfirst($subscription->billing_cycle) }}</td>
                            <td>₹{{ number_format($subscription->amount, 2) }}</td>
                            <td>{{ $subscription->starts_at?->format('d M Y') }}</td>
                            <td>{{ $subscription->ends_at?->format('d M Y') ?? 'No expiry' }}</td>
                            <td>
                                <span class="badge bg-{{
                                    $subscription->status === 'active' ? 'success' :
                                    ($subscription->status === 'trial' ? 'info' :
                                    ($subscription->status === 'expired' ? 'danger' : 'secondary'))
                                }}">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('super-admin.subscriptions.show', $subscription) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No subscriptions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $subscriptions->links() }}
        </div>
    </div>
</div>
</main>
@endsection
