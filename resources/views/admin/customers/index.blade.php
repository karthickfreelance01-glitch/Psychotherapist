@php $customers = \App\Support\DemoData::customers(); @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Customers'])

@section('content')
    <x-page-head title="Customers" text="View, search and manage all registered customers.">
        <button class="btn btn-white" data-toast="Customer list exported as CSV"><i class="fa-solid fa-file-export"></i> Export</button>
    </x-page-head>
    <div class="row g-4 mb-4">
        <div class="col-6 col-xl-3" data-reveal><x-stat-card label="Total customers" value="1,284" icon="fa-users" tone="blue" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="60"><x-stat-card label="Active subscribers" value="412" icon="fa-crown" tone="green" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="120"><x-stat-card label="New this month" value="86" icon="fa-user-plus" tone="violet" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="180"><x-stat-card label="Deactivated" value="17" icon="fa-user-slash" tone="rose" /></div>
    </div>
    <div class="panel" data-reveal>
        <div class="panel-head">
            <div class="filters flex-grow-1">
                <div class="input-icon flex-grow-1" style="max-width:320px"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" placeholder="Search name, email or mobile" data-filter-table="#custTable" aria-label="Search customers"></div>
                <select class="form-select w-auto" data-filter-status="#custTable" aria-label="Filter by subscription"><option value="">All subscriptions</option><option value="active">Active</option><option value="expired">Expired</option><option value="none">None</option></select>
                <select class="form-select w-auto" aria-label="Sort"><option>Newest first</option><option>Oldest first</option><option>Highest spend</option></select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-x" id="custTable">
                <thead><tr><th>Customer</th><th>Mobile</th><th>Joined</th><th>Subscription</th><th>Expiry</th><th>Total spent</th><th>Account</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @foreach ($customers as $c)
                        <tr data-status="{{ $c['plan'] }}">
                            <td><div class="cell-user"><span class="avatar avatar-sm tone-{{ $c['tone'] }}">{{ $c['initials'] }}</span><div><strong>{{ $c['name'] }}</strong><small>{{ $c['email'] }}</small></div></div></td>
                            <td>{{ $c['mobile'] }}</td>
                            <td>{{ $c['joined'] }}</td>
                            <td><x-badge :status="$c['plan']" /></td>
                            <td>{{ $c['expiry'] }}</td>
                            <td class="fw-semibold text-dark">₹{{ number_format($c['spent']) }}</td>
                            <td><div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" role="switch" {{ $c['status'] === 'Active' ? 'checked' : '' }} aria-label="Toggle account status" onchange="showToast(this.checked ? 'Customer activated' : 'Customer deactivated')"></div></td>
                            <td class="text-end"><div class="table-actions"><a href="{{ route('admin.customers.show', $c['id']) }}" title="View" aria-label="View"><i class="fa-regular fa-eye"></i></a><a href="{{ route('admin.customers.edit', $c['id']) }}" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pager"><span>Showing 1–7 of 1,284 customers</span>
            <ul class="pagination"><li class="page-item"><a class="page-link" href="#" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></a></li><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">3</a></li><li class="page-item"><a class="page-link" href="#" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></a></li></ul>
        </div>
    </div>
@endsection
