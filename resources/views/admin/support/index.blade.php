@php $tickets = \App\Support\DemoData::tickets(); @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Doctor Support'])

@section('content')
    <x-page-head title="Doctor support" text="Review and respond to customer support requests." />
    <div class="row g-4 mb-4">
        <div class="col-6 col-xl-3" data-reveal><x-stat-card label="Open" value="2" icon="fa-envelope-open-text" tone="blue" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="60"><x-stat-card label="In progress" value="1" icon="fa-spinner" tone="amber" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="120"><x-stat-card label="Answered" value="128" icon="fa-reply" tone="green" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="180"><x-stat-card label="Avg. response" value="6.2 h" icon="fa-stopwatch" tone="violet" /></div>
    </div>
    <div class="panel" data-reveal>
        <div class="panel-head">
            <div class="filters flex-grow-1">
                <div class="input-icon" style="min-width:260px"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" placeholder="Search requests" data-filter-table="#supTable" aria-label="Search requests"></div>
                <select class="form-select w-auto" data-filter-status="#supTable" aria-label="Filter status"><option value="">All statuses</option><option value="open">Open</option><option value="in progress">In Progress</option><option value="answered">Answered</option><option value="closed">Closed</option></select>
            </div>
        </div>
        <div class="table-responsive"><table class="table table-x" id="supTable">
            <thead><tr><th>ID</th><th>Customer</th><th>Subject</th><th>Category</th><th>Priority</th><th>Date</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($tickets as $t)
                    <tr data-status="{{ $t['status'] }}">
                        <td><span class="mono">{{ $t['id'] }}</span></td>
                        <td class="fw-semibold text-dark">{{ $t['customer'] }}</td>
                        <td>{{ $t['subject'] }}</td>
                        <td>{{ $t['category'] }}</td>
                        <td><x-badge :status="$t['priority']" /></td>
                        <td>{{ $t['date'] }}</td>
                        <td><x-badge :status="$t['status']" /></td>
                        <td class="text-end"><a href="{{ route('admin.support.show', $t['id']) }}" class="btn btn-soft btn-sm">Respond</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
@endsection
