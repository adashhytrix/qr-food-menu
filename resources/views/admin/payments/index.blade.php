@extends('admin.app')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Payment Management</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Pending Payments --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Pending Payments</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Table</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>UPI Reference</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pendingOrders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->table?->table_number ?? 'N/A' }}</td>
                            <td>{{ $order->customer_name ?? 'Guest' }}</td>
                            <td>₹{{ number_format($order->total, 2) }}</td>

                            <td colspan="3">
                                <form method="POST"
                                      action="{{ route('admin.payments.record', $order->id) }}"
                                      class="row g-2">
                                    @csrf

                                    <div class="col-md-3">
                                        <select name="payment_method"
                                                class="form-select payment-method"
                                                required>
                                            <option value="">Select Method</option>
                                            <option value="cash">Cash</option>
                                            <option value="upi">UPI</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <input type="text"
                                               name="reference"
                                               class="form-control upi-reference"
                                               placeholder="UPI Transaction ID">
                                    </div>

                                    <div class="col-md-3">
                                        <input type="text"
                                               name="notes"
                                               class="form-control"
                                               placeholder="Notes (optional)">
                                    </div>

                                    <div class="col-md-3">
                                        <button type="submit"
                                                class="btn btn-success w-100"
                                                onclick="return confirm('Confirm that payment has been received?')">
                                            Mark Paid
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No pending payments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $pendingOrders->links() }}
        </div>
    </div>

    {{-- Payment History --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Payment History</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Reference</th>
                        <th>Paid At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->order->order_number }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ strtoupper($payment->payment_method) }}
                                </span>
                            </td>
                            <td>₹{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->reference ?? 'N/A' }}</td>
                            <td>{{ $payment->paid_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <a href="{{ route('admin.payments.show', $payment->id) }}"
                                   class="btn btn-sm btn-primary">
                                    View Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No payment history available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $payments->links() }}
        </div>
    </div>

</div>
@endsection