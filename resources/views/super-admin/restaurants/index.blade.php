 @extends('super-admin.app')
 @section('content')
 
 <main class="main-content">


<div class="container ">
 <h3>Restaurant Management</h3>
   

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" class="row g-2 mb-4">
                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search name, slug or phone..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active"
                            @selected(request('status') === 'active')>
                            Active
                        </option>
                        <option value="inactive"
                            @selected(request('status') === 'inactive')>
                            Suspended
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary">Search</button>
                    <a href="{{ route('super-admin.restaurants.index') }}"
                       class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Restaurant</th>
                            <th>Phone</th>
                            <th>Plan</th>
                            <th>Products</th>
                            <th>Tables</th>
                            <th>Orders</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($restaurants as $restaurant)
                        <tr>
                            <td>{{ $restaurants->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $restaurant->name }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $restaurant->slug }}
                                </small>
                            </td>

                            <td>{{ $restaurant->phone ?? 'N/A' }}</td>

                            <td>
                                {{ $restaurant->currentSubscription?->plan?->name ?? 'No Plan' }}
                            </td>

                            <td>{{ $restaurant->products_count }}</td>
                            <td>{{ $restaurant->tables_count }}</td>
                            <td>{{ $restaurant->orders_count }}</td>

                            <td>
                                @if($restaurant->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Suspended</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('super-admin.restaurants.show', $restaurant->id) }}"
                                       class="btn btn-sm btn-primary">
                                        View
                                    </a>

                                    <form method="POST"
                                          action="{{ route('super-admin.restaurants.status', $restaurant->id) }}"
                                          onsubmit="return confirm('Are you sure you want to change this restaurant status?')">
                                        @csrf
                                        @method('PATCH')

                                        <button class="btn btn-sm {{ $restaurant->status ? 'btn-danger' : 'btn-success' }}">
                                            {{ $restaurant->status ? 'Suspend' : 'Activate' }}
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                No restaurants found.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

            {{ $restaurants->links() }}

        </div>
    </div>
</div>
 </main>
@endsection