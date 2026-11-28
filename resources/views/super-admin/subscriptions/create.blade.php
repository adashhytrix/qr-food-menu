
@extends('super-admin.app')

@section('content')
<main class="main-content flex-grow-1">
<div class="container-fluid">
    <h4 class="mb-4">Assign Subscription</h4>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('super-admin.subscriptions.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Select Restaurant</label>
                    <select name="restaurant_id" class="form-select" required>
                        <option value="">Choose Restaurant</option>
                        @foreach($restaurants as $restaurant)
                            <option value="{{ $restaurant->id }}"
                                @selected(old('restaurant_id') == $restaurant->id)>
                                {{ $restaurant->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('restaurant_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Select Plan</label>
                    <select name="plan_id" class="form-select" required>
                        <option value="">Choose Plan</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}"
                                @selected(old('plan_id') == $plan->id)>
                                {{ $plan->name }} —
                                Monthly ₹{{ $plan->monthly_price }} /
                                Yearly ₹{{ $plan->yearly_price }}
                            </option>
                        @endforeach
                    </select>
                    @error('plan_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Billing Cycle</label>
                    <select name="billing_cycle" class="form-select" required>
                        <option value="monthly">Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                    @error('billing_cycle')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Activate Subscription
                </button>

                <a href="{{ route('super-admin.subscriptions.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
</div>

</main>
@endsection
