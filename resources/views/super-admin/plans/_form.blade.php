@php
    $selectedFeatures = old(
        'features',
        isset($plan) ? ($plan->features ?? []) : []
    );
@endphp

<div class="mb-3">
    <label class="form-label">Plan Name</label>
    <input type="text"
           name="name"
           class="form-control"
           value="{{ old('name', $plan->name ?? '') }}"
           placeholder="Example: Basic"
           required>
    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Monthly Price (₹)</label>
        <input type="number"
               name="monthly_price"
               class="form-control"
               min="0"
               step="0.01"
               value="{{ old('monthly_price', $plan->monthly_price ?? 0) }}"
               required>
        @error('monthly_price') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Yearly Price (₹)</label>
        <input type="number"
               name="yearly_price"
               class="form-control"
               min="0"
               step="0.01"
               value="{{ old('yearly_price', $plan->yearly_price ?? 0) }}"
               required>
        @error('yearly_price') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Maximum Products</label>
        <input type="number"
               name="max_products"
               class="form-control"
               min="1"
               value="{{ old('max_products', $plan->max_products ?? 20) }}"
               required>
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Maximum Tables</label>
        <input type="number"
               name="max_tables"
               class="form-control"
               min="1"
               value="{{ old('max_tables', $plan->max_tables ?? 5) }}"
               required>
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Maximum Staff</label>
        <input type="number"
               name="max_staff"
               class="form-control"
               min="1"
               value="{{ old('max_staff', $plan->max_staff ?? 2) }}"
               required>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Plan Features</label>

    @foreach([
        'Digital Menu',
        'QR Code',
        'Basic Order Management',
        'Kitchen Display',
        'Reports',
        'Advanced Reports',
        'Staff Management',
        'Priority Support',
    ] as $feature)
        <div class="form-check">
            <input class="form-check-input"
                   type="checkbox"
                   name="features[]"
                   value="{{ $feature }}"
                   id="feature_{{ Str::slug($feature) }}"
                   @checked(in_array($feature, $selectedFeatures))>

            <label class="form-check-label"
                   for="feature_{{ Str::slug($feature) }}">
                {{ $feature }}
            </label>
        </div>
    @endforeach

    @error('features') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="form-check form-switch mb-4">
    <input class="form-check-input"
           type="checkbox"
           name="is_active"
           value="1"
           id="is_active"
           @checked(old('is_active', $plan->is_active ?? true))>

    <label class="form-check-label" for="is_active">
        Active Plan
    </label>
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($plan) ? 'Update Plan' : 'Create Plan' }}
</button>

<a href="{{ route('super-admin.plans.index') }}"
   class="btn btn-secondary">
    Cancel
</a>