
@extends('super-admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4>SaaS Revenue Dashboard</h4>
        <p class="text-muted">Subscription business performance overview</p>
    </div>

    {{-- Revenue Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Collected Revenue</p>
                    <h3>₹{{ number_format($totalRevenue, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">This Month</p>
                    <h3>₹{{ number_format($monthlyRevenue, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">This Year</p>
                    <h3>₹{{ number_format($yearlyRevenue, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Pending Collection</p>
                    <h3>₹{{ number_format($pendingRevenue, 2) }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Payment and Subscription Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Payments</p>
                    <h4>{{ $totalPayments }}</h4>
                    <small class="text-muted">
                        Paid: {{ $paidPayments }} |
                        Pending: {{ $pendingPayments }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Active Subscriptions</p>
                    <h4>{{ $activeSubscriptions }}</h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Trial Subscriptions</p>
                    <h4>{{ $trialSubscriptions }}</h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Expired / Cancelled</p>
                    <h4>{{ $expiredSubscriptions + $cancelledSubscriptions }}</h4>
                    <small class="text-muted">
                        Expired: {{ $expiredSubscriptions }} |
                        Cancelled: {{ $cancelledSubscriptions }}
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- Monthly Revenue Chart --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Monthly Revenue (Last 12 Months)</h5>
        </div>

        <div class="card-body">
            <div style="height: 320px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Plan Wise Revenue --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Plan-wise Revenue</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Collected Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($planRevenue as $plan)
                        <tr>
                            <td>{{ $plan->name }}</td>
                            <td>₹{{ number_format($plan->revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">
                                No plan revenue found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Recent Subscription Payments</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Payment No.</th>
                        <th>Restaurant</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Paid Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentPayments as $payment)
                        <tr>
                            <td>{{ $payment->payment_number }}</td>
                            <td>{{ $payment->restaurant->name }}</td>
                            <td>{{ $payment->subscription->plan->name }}</td>
                            <td>₹{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->paid_at?->format('d M Y') ?? '-' }}</td>
                            <td>{{ ucfirst($payment->status) }}</td>
                            <td>
                                <a href="{{ route('super-admin.subscription-payments.show', $payment) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No payment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const revenueLabels = @json($chartLabels);
const revenueValues = @json($chartRevenue);

const chartElement = document.getElementById('revenueChart');

new Chart(chartElement, {
    type: 'bar',

    data: {
        labels: revenueLabels,
        datasets: [{
            label: 'Collected Revenue (₹)',
            data: revenueValues,
            borderWidth: 1,
            borderRadius: 5
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value;
                    }
                }
            }
        },

        plugins: {
            legend: {
                display: true
            }
        }
    }
});
</script>
@endpush
