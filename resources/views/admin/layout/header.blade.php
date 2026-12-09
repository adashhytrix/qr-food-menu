@php
    $routeParts = explode('.', request()->route()?->getName() ?? 'admin.dashboard');
    $sectionName = $routeParts[1] ?? 'dashboard';
    $pageTitle = ucwords(str_replace(['-', '_'], ' ', $sectionName));
@endphp
<header class="topbar">
    <button class="icon-btn menu-toggle d-lg-none" id="menuToggle" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>
    <div class="page-title">{{ $pageTitle }}</div>
    <div class="top-actions">
        <a class="restaurant-profile" href="{{ route('admin.profile.index') }}" aria-label="Edit {{ $currentRestaurant->name }} profile">
            @if($currentRestaurant->logo)
                <img class="avatar" src="{{ asset('storage/'.$currentRestaurant->logo) }}" alt="">
            @else
                <span class="avatar avatar-fallback" aria-hidden="true">{{ mb_strtoupper(mb_substr($currentRestaurant->name, 0, 1)) }}</span>
            @endif
            <span class="user-name">{{ $currentRestaurant->name }}</span>
        </a>
    </div>
</header>