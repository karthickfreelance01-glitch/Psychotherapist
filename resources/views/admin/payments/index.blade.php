@php $payments = \App\Support\DemoData::payments(); @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Payments'])

@section('content')
    <x-page-head title="Payments" text="All Razorpay transactions, verified server-side and via webhooks.">
        <div class="dropdown">
            <button class="btn btn-white" data-bs-toggle="dropdown"><i class="fa-solid fa-file-export"></i> Export report</button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="border-radius:12px">
                <li><a class="dropdown-item rounded-3" href="#" data-toast="Payments exported as CSV"><i class="fa-solid fa-file-csv me-2"></i>CSV</a></li>
                <li><a class="dropdown-item rounded-3" href="#" data-toast="Payments exported as Excel"><i class="fa-solid fa-file-excel me-2"></i>Excel</a></li>
                <li><a class="dropdown-item rounded-3" href="#" data-toast="Payments exported as PDF"><i class="fa-solid fa-file-pdf me-2"></i>PDF</a></li>
            </ul>
        </div>
    </x-page-head>
    <div class="row g-4 mb-4">
        <div class="col-6 col-xl-3" data-reveal><x-stat-card label="Total collected" value="₹2,01,098" icon="fa-indian-rupee-sign" tone="green" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="60"><x-stat-card label="Successful" value="603" icon="fa-circle-check" tone="blue" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="120"><x-stat-card label="Failed / cancelled" value="24" icon="fa-circle-xmark" tone="rose" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="180"><x-stat-card label="Pending" value="2" icon="fa-clock" tone="amber" /></div>
    </div>
    <div class="panel" data-reveal>
        <div class="panel-head">
            <div class="filters flex-grow-1">
                <div class="input-icon" style="min-width:260px"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" placeholder="Search by customer, order or payment ID" data-filter-table="#payTable" aria-label="Search payments"></div>
                <select class="form-select w-auto" data-filter-status="#payTable" aria-label="Filter status"><option value="">All statuses</option><option value="success">Success</option><option value="failed">Failed</option><option value="pending">Pending</option><option value="cancelled">Cancelled</option></select>
                <input type="date" class="form-control w-auto" value="2026-11-01" aria-label="From date">
                <input type="date" class="form-control w-auto" value="2026-12-14" aria-label="To date">
            </div>
        </div>
        <div class="table-responsive"><table class="table table-x" id="payTable">
            <thead><tr><th>Payment</th><th>Customer</th><th>Razorpay order / payment</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($payments as $p)
                    <tr data-status="{{ $p['status'] }}">
                        <td><span class="mono">{{ $p['id'] }}</span></td>
                        <td><strong class="d-block text-dark">{{ $p['customer'] }}</strong><small class="text-muted-x">{{ $p['email'] }}</small></td>
                        <td><span class="mono">{{ $p['order'] }}</span><small class="d-block mt-1 mono" style="background:none;padding:0">{{ $p['payment'] }}</small></td>
                        <td class="fw-semibold text-dark">₹{{ $p['amount'] }}</td>
                        <td>{{ $p['method'] }}</td>
                        <td>{{ $p['date'] }}</td>
                        <td><x-badge :status="$p['status']" /></td>
                        <td class="text-end"><div class="table-actions"><a href="{{ route('admin.payments.show', $p['id']) }}" aria-label="View details"><i class="fa-regular fa-eye"></i></a></div></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <div class="pager"><span>Showing 1–8 of 629 transactions</span><ul class="pagination"><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">3</a></li></ul></div>
    </div>
@endsection
