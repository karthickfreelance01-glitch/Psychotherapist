@php $subs = \App\Support\DemoData::subscriptions(); @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Subscriptions'])

@section('content')
    <x-page-head title="Subscriptions" text="Active and expired subscriptions with renewal management.">
        <button class="btn btn-white" data-toast="Expiry check completed: 3 subscriptions expired today"><i class="fa-solid fa-rotate"></i> Run expiry check</button>
    </x-page-head>
    <div class="row g-4 mb-4">
        <div class="col-md-4" data-reveal><x-stat-card label="Active" value="412" icon="fa-circle-check" tone="green" /></div>
        <div class="col-md-4" data-reveal data-delay="60"><x-stat-card label="Expiring in 7 days" value="38" icon="fa-bell" tone="amber" /></div>
        <div class="col-md-4" data-reveal data-delay="120"><x-stat-card label="Expired" value="188" icon="fa-hourglass-end" tone="rose" /></div>
    </div>
    <div class="panel" data-reveal>
        <div class="panel-head">
            <div class="filters flex-grow-1">
                <div class="input-icon" style="min-width:260px"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" placeholder="Search subscriptions" data-filter-table="#subTable" aria-label="Search subscriptions"></div>
                <select class="form-select w-auto" data-filter-status="#subTable" aria-label="Filter status"><option value="">All statuses</option><option value="active">Active</option><option value="expired">Expired</option></select>
            </div>
        </div>
        <div class="table-responsive"><table class="table table-x" id="subTable">
            <thead><tr><th>ID</th><th>Customer</th><th>Plan</th><th>Start</th><th>Expiry</th><th>Days left</th><th>Status</th><th class="text-end">Manage</th></tr></thead>
            <tbody>
                @foreach ($subs as $s)
                    <tr data-status="{{ $s['status'] }}">
                        <td><span class="mono">{{ $s['id'] }}</span></td>
                        <td class="fw-semibold text-dark">{{ $s['customer'] }}</td>
                        <td>{{ $s['plan'] }}</td>
                        <td>{{ $s['start'] }}</td>
                        <td>{{ $s['expiry'] }}</td>
                        <td style="min-width:120px"><div class="d-flex align-items-center gap-2"><div class="progress-x flex-grow-1"><span style="width:{{ round($s['days_left'] / 30 * 100) }}%"></span></div><small>{{ $s['days_left'] }}d</small></div></td>
                        <td><x-badge :status="$s['status']" /></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-soft btn-sm" data-bs-toggle="dropdown">Manage <i class="fa-solid fa-chevron-down small"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="border-radius:12px">
                                    <li><a class="dropdown-item rounded-3" href="#" data-toast="Extended by 30 days"><i class="fa-solid fa-calendar-plus me-2"></i>Extend 30 days</a></li>
                                    <li><a class="dropdown-item rounded-3" href="#" data-toast="Renewal reminder sent"><i class="fa-regular fa-envelope me-2"></i>Send renewal reminder</a></li>
                                    <li><a class="dropdown-item rounded-3 text-danger" href="#" data-toast="Subscription cancelled"><i class="fa-solid fa-ban me-2"></i>Cancel subscription</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
@endsection
