
@extends('admin.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Reports & Analytics</h3>
            <p class="text-muted mb-0">Restaurant business performance</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Date Filter --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.reports.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from"
                           value="{{ $from->toDateString() }}"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to"
                           value="{{ $to->toDateString() }}"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary">Apply Filter</button>

                    <a href="{{ route('admin.reports.index') }}"
                       class="btn btn-secondary">Today</a>
                </div>

            </form>

        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Orders</p>
                    <h3>{{ $totalOrders }}</h3>
                    <small class="text-muted">All order statuses</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Completed Orders</p>
                    <h3 class="text-success">{{ $completedOrders }}</h3>
                    <small class="text-muted">Completed orders</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Paid Sales</p>
                    <h3 class="text-success">
                        ₹{{ number_format($totalSales, 2) }}
                    </h3>
                    <small class="text-muted">Paid orders only</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Pending Payments</p>
                    <h3 class="text-danger">
                        ₹{{ number_format($pendingPayments, 2) }}
                    </h3>
                    <small class="text-muted">Unpaid orders</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Daily Sales --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Daily Sales Report</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Paid Orders</th>
                        <th>Total Sales</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($dailySales as $sale)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                            </td>
                            <td>{{ $sale->total_orders }}</td>
                            <td class="text-success fw-bold">
                                ₹{{ number_format($sale->total_sales, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">
                                No paid sales found for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

    {{-- Best Selling Products --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Top Selling Food Items</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Food Item</th>
                        <th>Quantity Sold</th>
                        <th>Revenue</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bestSellingItems as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->total_quantity }}</td>
                            <td>
                                ₹{{ number_format($item->total_revenue, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                No product sales found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

    <div class="alert alert-light border">
        <strong>Cancelled Orders:</strong> {{ $cancelledOrders }}
        <span class="text-muted ms-2">
            These orders are excluded from the best-selling items report.
        </span>
    </div>

</div>

@endsection
