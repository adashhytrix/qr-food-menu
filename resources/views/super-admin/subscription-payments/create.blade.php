
@extends('super-admin.app')

@section('content')
<main class="main-content flex-grow-1">
<div class="container-fluid">

    <h4 class="mb-4">Add Subscription Payment</h4>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('super-admin.subscription-payments.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Select Subscription</label>

                    <select name="subscription_id" class="form-select" required>
                        <option value="">Choose Subscription</option>

                        @foreach($subscriptions as $subscription)
                            <option value="{{ $subscription->id }}"
                                @selected(old('subscription_id') == $subscription->id)>
                                {{ $subscription->restaurant->name }}
                                — {{ $subscription->plan->name }}
                                — ₹{{ $subscription->amount }}
                            </option>
                        @endforeach
                    </select>

                    @error('subscription_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>

                    <select name="payment_method" class="form-select" required>
                        <option value="">Select Method</option>
                        <option value="cash">Cash</option>
                        <option value="upi">UPI</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>

                    @error('payment_method')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Transaction / Reference ID</label>
                    <input type="text" name="transaction_id"
                           class="form-control"
                           value="{{ old('transaction_id') }}"
                           placeholder="Enter UPI or bank reference ID">

                    @error('transaction_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control"
                              rows="3">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Pending Payment
                </button>

                <a href="{{ route('super-admin.subscription-payments.index') }}"
                   class="btn btn-secondary">Cancel</a>
            </form>

        </div>
    </div>
</div>
</main>
@endsection
