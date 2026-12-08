@extends('admin.app')

@section('title', 'Restaurant profile')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Restaurant profile</h2>
        <p class="text-muted mb-0">Manage the details and logo shown across your restaurant workspace and public menu.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4">
                            <div class="brand-preview">
                                @if($restaurant->logo)
                                    <img id="logoPreview" src="{{ asset('storage/'.$restaurant->logo) }}" alt="{{ $restaurant->name }} logo">
                                @else
                                    <img id="logoPreview" class="d-none" src="" alt="">
                                    <span id="logoFallback" aria-hidden="true">{{ mb_strtoupper(mb_substr($restaurant->name, 0, 1)) }}</span>
                                @endif
                            </div>
                            <div>
                                <h5 class="mb-1">{{ $restaurant->name }}</h5>
                                <p class="text-muted small mb-0">This branding appears in your admin panel and on your digital menu.</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="logo" class="form-label fw-semibold">Restaurant logo</label>
                            <input
                                type="file"
                                id="logo"
                                name="logo"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                            >
                            <div class="form-text">JPG, PNG, or WebP. Maximum file size: 2 MB.</div>
                            @if($restaurant->logo)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogo">
                                    <label class="form-check-label" for="removeLogo">Remove current logo</label>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Restaurant name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $restaurant->name) }}"
                                maxlength="150"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone number</label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-control"
                                value="{{ old('phone', $restaurant->phone) }}"
                                maxlength="20"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">Address</label>
                            <textarea
                                id="address"
                                name="address"
                                class="form-control"
                                rows="3"
                                maxlength="255"
                            >{{ old('address', $restaurant->address) }}</textarea>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div class="small text-muted">
                                Public menu: <span class="fw-semibold">/menu/{{ $restaurant->slug }}</span>
                            </div>
                            <button type="submit" class="btn btn-success px-4">
                                Save restaurant details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Owner account</h5>
                    <div class="mb-3">
                        <div class="small text-muted">Name</div>
                        <div class="fw-semibold">{{ $admin->name }}</div>
                    </div>
                    <div>
                        <div class="small text-muted">Email</div>
                        <div class="fw-semibold text-break">{{ $admin->email }}</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Current plan</h5>
                    @if($subscription && $subscription->plan)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold">{{ $subscription->plan->name }}</span>
                            <span class="badge text-bg-success">{{ ucfirst($subscription->status) }}</span>
                        </div>
                        <p class="text-muted small mb-0">
                            @if($subscription->ends_at)
                                Renews or expires {{ $subscription->ends_at->format('d M Y') }}.
                            @else
                                No expiry date is set.
                            @endif
                        </p>
                    @else
                        <p class="text-muted mb-0">No active plan was found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .brand-preview {
        width: 76px;
        height: 76px;
        flex: 0 0 76px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border: 1px solid #e5e9e5;
        border-radius: 18px;
        color: #fff;
        background: #1c704f;
        font-size: 30px;
        font-weight: 750;
    }

    .brand-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<script>
    const logoInput = document.getElementById('logo');
    const logoPreview = document.getElementById('logoPreview');
    const logoFallback = document.getElementById('logoFallback');
    const removeLogo = document.getElementById('removeLogo');

    if (logoInput && logoPreview) {
        logoInput.addEventListener('change', () => {
            const file = logoInput.files && logoInput.files[0];
            if (!file) return;

            logoPreview.src = URL.createObjectURL(file);
            logoPreview.classList.remove('d-none');
            if (logoFallback) logoFallback.classList.add('d-none');
            if (removeLogo) removeLogo.checked = false;
        });
    }
</script>
@endsection
