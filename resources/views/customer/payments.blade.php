@php $payments = array_filter(\App\Support\DemoData::payments(), fn ($p) => $p['customer'] === 'Priya Sharma'); @endphp
@extends('layouts.dashboard', ['title' => 'Payment History'])

@section('content')
    <x-page-head title="Payment History" text="All your Razorpay transactions and receipts." />
    <div class="row g-4 mb-4">
        <div class="col-md-4" data-reveal><x-stat-card label="Total paid" value="₹998" icon="fa-indian-rupee-sign" tone="green" /></div>
        <div class="col-md-4" data-reveal data-delay="80"><x-stat-card label="Successful payments" value="2" icon="fa-circle-check" tone="blue" /></div>
        <div class="col-md-4" data-reveal data-delay="160"><x-stat-card label="Last payment" value="01 Dec" icon="fa-calendar" tone="violet" /></div>
    </div>
    <div class="panel" data-reveal>
        <div class="panel-head"><div><h5>Transactions</h5><p>Verified by Razorpay signature on our server</p></div></div>
        <div class="table-responsive">
            <table class="table table-x">
                <thead><tr><th>Payment</th><th>Razorpay transaction ID</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th class="text-end">Receipt</th></tr></thead>
                <tbody>
                    @foreach ($payments as $p)
                        <tr>
                            <td><span class="mono">{{ $p['id'] }}</span></td>
                            <td><span class="mono">{{ $p['payment'] }}</span><small class="d-block text-muted-x mt-1">{{ $p['order'] }}</small></td>
                            <td class="fw-semibold text-dark">₹{{ number_format($p['amount'], 2) }}</td>
                            <td>{{ $p['method'] }}</td>
                            <td>{{ $p['date'] }}</td>
                            <td><x-badge :status="$p['status']" /></td>
                            <td class="text-end"><a href="{{ route('customer.payments.invoice', $p['id']) }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-download"></i> Invoice</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
