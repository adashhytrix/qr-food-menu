@extends('admin.app')

@push('styles')
<style>
    .receipt-page {
        max-width: 900px;
        margin: 0 auto;
        padding: 32px 24px;
    }

    .receipt-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .receipt-toolbar h1 {
        margin: 0;
        color: #26332b;
        font-size: 24px;
        font-weight: 700;
    }

    .receipt-paper {
        overflow: hidden;
        border: 1px solid #e3e9e4;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 32px #1c3c2b12;
    }

    .receipt-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        padding: 28px 32px;
        border-bottom: 1px solid #e8eee9;
    }

    .receipt-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .receipt-logo,
    .receipt-logo-fallback {
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        border-radius: 12px;
        object-fit: cover;
    }

    .receipt-logo-fallback {
        display: grid;
        place-items: center;
        color: #fff;
        background: #226746;
        font-size: 24px;
        font-weight: 700;
    }

    .receipt-restaurant-name {
        margin: 0 0 5px;
        color: #26332b;
        font-size: 20px;
        font-weight: 700;
    }

    .receipt-contact {
        margin: 2px 0 0;
        color: #69756d;
        font-size: 13px;
    }

    .receipt-heading {
        flex: 0 0 auto;
        text-align: right;
    }

    .receipt-heading h2 {
        margin: 0 0 8px;
        color: #26332b;
        font-size: 20px;
        font-weight: 700;
    }

    .receipt-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        color: #226746;
        background: #edf5f0;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
    }

    .receipt-body {
        padding: 28px 32px;
    }

    .receipt-details {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px 24px;
        margin: 0 0 28px;
    }

    .receipt-details div {
        min-width: 0;
    }

    .receipt-details dt,
    .receipt-section-label {
        margin: 0 0 5px;
        color: #7a857d;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .receipt-details dd {
        margin: 0;
        overflow-wrap: anywhere;
        color: #26332b;
        font-size: 14px;
        font-weight: 600;
    }

    .receipt-table {
        width: 100%;
        border-collapse: collapse;
    }

    .receipt-table th {
        padding: 11px 12px;
        border-top: 1px solid #e8eee9;
        border-bottom: 1px solid #e8eee9;
        color: #69756d;
        background: #f7f9f7;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-align: left;
        text-transform: uppercase;
    }

    .receipt-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf0ed;
        color: #354139;
        font-size: 13px;
    }

    .receipt-table .number {
        text-align: right;
        white-space: nowrap;
    }

    .receipt-totals {
        width: min(100%, 340px);
        margin: 20px 0 0 auto;
    }

    .receipt-total-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 6px 0;
        color: #69756d;
        font-size: 13px;
    }

    .receipt-total-row strong {
        color: #354139;
        font-weight: 600;
        white-space: nowrap;
    }

    .receipt-grand-total {
        margin-top: 8px;
        padding-top: 14px;
        border-top: 1px solid #dfe7e0;
        color: #26332b;
        font-size: 16px;
        font-weight: 700;
    }

    .receipt-grand-total strong {
        color: #226746;
        font-size: 20px;
        font-weight: 700;
    }

    .receipt-footer {
        padding: 18px 32px;
        border-top: 1px solid #e8eee9;
        color: #69756d;
        font-size: 12px;
        text-align: center;
    }

    .receipt-footer p {
        margin: 0;
    }

    @media (max-width: 640px) {
        .receipt-page {
            padding: 24px 14px;
        }

        .receipt-toolbar {
            align-items: flex-start;
        }

        .receipt-header {
            flex-direction: column;
            padding: 22px;
        }

        .receipt-heading {
            text-align: left;
        }

        .receipt-body {
            padding: 22px 16px;
        }

        .receipt-details {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .receipt-table th,
        .receipt-table td {
            padding-right: 7px;
            padding-left: 7px;
        }

        .receipt-footer {
            padding-right: 18px;
            padding-left: 18px;
        }
    }

    @page {
        size: A4;
        margin: 14mm;
    }

    @media print {
        html,
        body {
            width: 100%;
            min-width: 0 !important;
            margin: 0 !important;
            color: #26332b !important;
            background: #fff !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        body * {
            visibility: hidden !important;
        }

        #payment-receipt,
        #payment-receipt * {
            visibility: visible !important;
        }

        .sidebar,
        .sidebar-overlay,
        .topbar,
        .receipt-toolbar {
            display: none !important;
        }

        .main {
            min-height: 0 !important;
            margin: 0 !important;
        }

        .receipt-page {
            position: absolute;
            inset: 0 auto auto 0;
            width: 100%;
            max-width: none;
            margin: 0 !important;
            padding: 0 !important;
        }

        #payment-receipt {
            width: 100%;
            overflow: visible;
            border: 0;
            border-radius: 0;
            box-shadow: none;
        }

        .receipt-header,
        .receipt-body {
            padding-right: 0;
            padding-left: 0;
        }

        .receipt-table thead {
            display: table-header-group;
        }

        .receipt-table tr,
        .receipt-details,
        .receipt-totals,
        .receipt-footer {
            break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')
<div class="receipt-page">
    <div class="receipt-toolbar">
        <h1>Payment Receipt</h1>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer me-1" aria-hidden="true"></i>
            Print Receipt
        </button>
    </div>

    <article class="receipt-paper" id="payment-receipt" aria-label="Payment receipt">
        <header class="receipt-header">
            <div class="receipt-brand">
                @if($restaurant->logo)
                    <img class="receipt-logo"
                         src="{{ asset('storage/'.$restaurant->logo) }}"
                         alt="">
                @else
                    <span class="receipt-logo-fallback" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($restaurant->name, 0, 1)) }}
                    </span>
                @endif
                <div>
                    <p class="receipt-restaurant-name">{{ $restaurant->name }}</p>
                    @if($restaurant->address)
                        <p class="receipt-contact">{{ $restaurant->address }}</p>
                    @endif
                    @if($restaurant->phone)
                        <p class="receipt-contact">{{ $restaurant->phone }}</p>
                    @endif
                </div>
            </div>

            <div class="receipt-heading">
                <h2>Payment Receipt</h2>
                <span class="receipt-status">PAYMENT RECEIVED</span>
            </div>
        </header>

        <div class="receipt-body">
            <dl class="receipt-details">
                <div>
                    <dt>Receipt ID</dt>
                    <dd>#{{ $payment->id }}</dd>
                </div>
                <div>
                    <dt>Order Number</dt>
                    <dd>{{ $payment->order->order_number }}</dd>
                </div>
                <div>
                    <dt>Payment Date</dt>
                    <dd>{{ $payment->paid_at?->format('d M Y, h:i A') ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt>Customer</dt>
                    <dd>{{ $payment->order->customer_name ?: 'Guest' }}</dd>
                    @if($payment->order->customer_phone)
                        <dd class="receipt-contact">{{ $payment->order->customer_phone }}</dd>
                    @endif
                </div>
                <div>
                    <dt>Table</dt>
                    <dd>{{ $payment->order->table?->table_number ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt>Payment Method</dt>
                    <dd>{{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</dd>
                </div>
                <div>
                    <dt>Transaction Reference</dt>
                    <dd>{{ $payment->reference ?: 'N/A' }}</dd>
                </div>
            </dl>

            <p class="receipt-section-label">Order items</p>
            <table class="receipt-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="number">Qty</th>
                        <th class="number">Price</th>
                        <th class="number">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payment->order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="number">{{ $item->quantity }}</td>
                            <td class="number">₹{{ number_format($item->price, 2) }}</td>
                            <td class="number">₹{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No order items recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="receipt-totals">
                <div class="receipt-total-row">
                    <span>Subtotal</span>
                    <strong>₹{{ number_format($payment->order->subtotal, 2) }}</strong>
                </div>
                <div class="receipt-total-row">
                    <span>Tax</span>
                    <strong>₹{{ number_format($payment->order->tax, 2) }}</strong>
                </div>
                <div class="receipt-total-row">
                    <span>Order total</span>
                    <strong>₹{{ number_format($payment->order->total, 2) }}</strong>
                </div>
                <div class="receipt-total-row receipt-grand-total">
                    <span>Total paid</span>
                    <strong>₹{{ number_format($payment->amount, 2) }}</strong>
                </div>
            </div>
        </div>

        <footer class="receipt-footer">
            <p>Payment successfully received. Thank you for dining with {{ $restaurant->name }}.</p>
        </footer>
    </article>
</div>
@endsection
