@php $tickets = array_filter(\App\Support\DemoData::tickets(), fn ($t) => $t['customer'] === 'Priya Sharma'); @endphp
@extends('layouts.dashboard', ['title' => 'Doctor Support'])

@section('content')
    <x-page-head title="Doctor Support" text="Ask questions about your exercises and wellbeing. Our doctors reply within 24 hours.">
        <a href="{{ route('customer.support.create') }}" class="btn btn-brand"><i class="fa-solid fa-plus"></i> New request</a>
    </x-page-head>

    <div class="row g-4 mb-4">
        <div class="col-lg-8" data-reveal>
            <div class="panel h-100 p-4 d-flex flex-column flex-md-row gap-4 align-items-md-center">
                <div class="about-panel p-4" style="transform:none;min-width:220px">
                    <div class="doc-avatar" style="width:64px;height:64px;font-size:1.6rem;border-radius:20px"><i class="fa-solid fa-user-doctor"></i></div>
                    <h3 class="h6 mt-3 mb-1">Dr. Ananya Rao</h3>
                    <small style="opacity:.85">Lead Psychotherapist</small>
                </div>
                <div>
                    <h5 class="mb-2">Your doctor support is <span class="text-success">available</span></h5>
                    <p class="text-muted-x mb-3">Describe what you're experiencing and attach any context. You'll be notified when the doctor responds.</p>
                    <div class="d-flex flex-wrap gap-3 small">
                        <span><i class="fa-solid fa-clock text-primary me-1"></i> Avg. reply: 6 hours</span>
                        <span><i class="fa-solid fa-calendar-check text-primary me-1"></i> {{ config('site.hours') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4" data-reveal data-delay="100">
            <div class="row g-3 h-100">
                <div class="col-6 col-lg-12"><x-stat-card label="Open requests" value="0" icon="fa-envelope-open-text" tone="amber" /></div>
                <div class="col-6 col-lg-12"><x-stat-card label="Answered" value="2" icon="fa-reply" tone="green" /></div>
            </div>
        </div>
    </div>

    <div class="panel" data-reveal>
        <div class="panel-head"><div><h5>Support history</h5><p>All your requests and their status</p></div></div>
        <div class="table-responsive">
            <table class="table table-x">
                <thead><tr><th>Request</th><th>Subject</th><th>Category</th><th>Date</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach ($tickets as $t)
                        <tr>
                            <td><span class="mono">{{ $t['id'] }}</span></td>
                            <td class="fw-semibold text-dark">{{ $t['subject'] }}</td>
                            <td>{{ $t['category'] }}</td>
                            <td>{{ $t['date'] }}</td>
                            <td><x-badge :status="$t['status']" /></td>
                            <td class="text-end"><a href="{{ route('customer.support.show', $t['id']) }}" class="btn btn-soft btn-sm">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
