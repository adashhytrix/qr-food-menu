@extends('staff.app')
@section('content')

<main class="main-content">
<div class="container py-5">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h3>Welcome, {{ auth('staff')->user()->name }}</h3>

            <p class="text-muted">
                Restaurant: {{ auth('staff')->user()->restaurant->name }}
            </p>

            <p>
                Your Role:
                <span class="badge bg-primary">
                    {{ ucfirst(auth('staff')->user()->role) }}
                </span>
            </p>

            {{-- @if(auth('staff')->user()->role === 'kitchen' ||
                auth('staff')->user()->role === 'manager')

                <a href="{{ route('staff.kitchen') }}"
                   class="btn btn-success">
                    Open Kitchen Dashboard
                </a>

            @endif --}}

          

        </div>
    </div>

</div>
</main>
@endsection
