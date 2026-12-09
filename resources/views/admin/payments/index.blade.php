@extends('admin.app')

@section('title', 'Payment Management')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Payment Management</h3>
        <p class="text-muted mb-0">Configure UPI payments and review customer payment references.</p>
    </div>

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

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">UPI payment settings</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.payments.settings') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 align-items-start">
                    <div class="col-12 col-lg-5">
                        <label for="upi_id" class="form-label fw-semibold">Restaurant UPI ID</label>
                        <input
                            type="text"
                            id="upi_id"
                            name="upi_id"
                            class="form-control"
                            value="{{ old('upi_id', $restaurant->upi_id) }}"
                            placeholder="restaurant@bank"
                            maxlength="255"
                            autocomplete="off"
                        >
                        <div class="form-text">Customers can pay using a UPI app and submit their transaction reference for verification.</div>
                        @error('upi_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-lg-5">
                        <label for="upi_qr" class="form-label fw-semibold">UPI QR image <span class="text-muted fw-normal">(optional)</span></label>
                        <input
                            type="file"
                            id="upi_qr"
                            name="upi_qr"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <div class="form-text">Upload the QR image provided by your UPI app. JPG, PNG, or WebP up to 2 MB.</div>
                        @error('upi_qr') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        @if($restaurant->upi_qr_code)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="remove_upi_qr" value="1" id="removeUpiQr">
                                <label class="form-check-label" for="removeUpiQr">Remove saved QR image</label>
                            </div>
                        @endif
                    </div>

                    @if($restaurant->upi_qr_code)
                        <div class="col-12 col-lg-2">
                            <div class="small text-muted mb-2">Current QR</div>
                            <img
                                src="{{ asset('storage/'.$restaurant->upi_qr_code) }}"
                                alt="Restaurant UPI QR code"
                                style="width: 120px; height: 120px; object-fit: contain; border: 1px solid #e5e7eb; border-radius: 8px; padding: 6px;"
                            >
                        </div>
                    @endif
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                    <button type="submit" class="btn btn-success">Save UPI settings</button>
                    @if($restaurant->upi_id)
                        <span class="badge text-bg-success">UPI enabled</span>
                    @else
                        <span class="badge text-bg-secondary">UPI not configured</span>
                    @endif
                </div>
            </form>
            <p class="small text-muted mt-3 mb-0">
                Payments are not verified automatically. Confirm each UPI transaction in your bank or UPI app before approving it.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">UPI references awaiting verification</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Table / customer</th>
                        <th>Amount</th>
                        <th>Transaction reference</th>
                        <th>Submitted</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingUpiSubmissions as $submission)
                        <tr>
                            <td class="fw-semibold">{{ $submission->order->order_number }}</td>
                            <td>
                                {{ $submission->order->table?->table_number ?? 'N/A' }}
                                <div class="small text-muted">{{ $submission->order->customer_name ?? 'Guest' }}</div>
                            </td>
                            <td>₹{{ number_format($submission->order->total, 2) }}</td>
                            <td class="font-monospace">{{ $submission->reference }}</td>
                            <td>{{ $submission->submitted_at->format('d M, h:i A') }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('admin.payments.upi.approve', $submission->id) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-success"
                                            onclick="return confirm('Verify this payment in your UPI or bank account, then approve it?')"
                                        >Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.payments.upi.reject', $submission->id) }}" class="d-flex gap-1">
                                        @csrf
                                        <input type="text" name="review_notes" class="form-control form-control-sm" placeholder="Reason (optional)" aria-label="Rejection reason">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No UPI references awaiting review.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $pendingUpiSubmissions->links() }}
        </div>
    </div>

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
                        <th>Payment reference</th>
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