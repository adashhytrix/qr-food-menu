
@extends('super-admin.app')

@section('content')
<main class="main-content flex-grow-1">

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Subscription Details</h4>
        <a href="{{ route('super-admin.subscriptions.index') }}"
           class="btn btn-secondary">Back</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header">Current Record</div>
        <div class="card-body">
            <p><strong>Restaurant:</strong> {{ $subscription->restaurant->name }}</p>
            <p><strong>Plan:</strong> {{ $subscription->plan->name }}</p>
            <p><strong>Billing:</strong> {{ ucfirst($subscription->billing_cycle) }}</p>
            <p><strong>Amount:</strong> ₹{{ number_format($subscription->amount, 2) }}</p>
            <p><strong>Start:</strong> {{ $subscription->starts_at?->format('d M Y') }}</p>
            <p><strong>Expiry:</strong> {{ $subscription->ends_at?->format('d M Y') ?? 'No expiry' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($subscription->status) }}</p>

            @if(in_array($subscription->status, ['active', 'trial'], true))
                <hr>

                <form method="POST"
                      action="{{ route('super-admin.subscriptions.extend', $subscription) }}"
                      class="row g-2 mb-3">
                    @csrf
                    @method('PATCH')

                    <div class="col-md-4">
                        <label class="form-label">Extend by days</label>
                        <input type="number" name="days" min="1" max="3650"
                               class="form-control" value="30" required>
                        @error('days')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-success">
                            Extend Expiry
                        </button>
                    </div>
                </form>

                <form method="POST"
                      action="{{ route('super-admin.subscriptions.cancel', $subscription) }}"
                      onsubmit="return confirm('Are you sure you want to cancel this subscription?')">
                    @csrf
                    @method('PATCH')

                    <button class="btn btn-danger">
                        Cancel Subscription
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">Restaurant Subscription History</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Billing</th>
                        <th>Amount</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($history as $item)
                        <tr>
                            <td>{{ $item->plan->name }}</td>
                            <td>{{ ucfirst($item->billing_cycle) }}</td>
                            <td>₹{{ number_format($item->amount, 2) }}</td>
                            <td>{{ $item->starts_at?->format('d M Y') }}</td>
                            <td>{{ $item->ends_at?->format('d M Y') ?? 'No expiry' }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>
@endsection
