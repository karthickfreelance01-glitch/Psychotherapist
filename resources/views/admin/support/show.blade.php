@php
    use App\Support\DemoData;
    $customer = collect(DemoData::customers())->firstWhere('name', $ticket['customer']);
@endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => $ticket['id']])

@section('content')
    <x-page-head :title="$ticket['subject']" :back-url="route('admin.support')" back-label="Doctor Support" :crumb="$ticket['id']">
        <x-badge :status="$ticket['status']" />
    </x-page-head>
    <div class="row g-4">
        <div class="col-xl-8" data-reveal>
            <div class="panel">
                <div class="panel-body thread">
                    @foreach (DemoData::thread() as $m)
                        <div class="msg {{ $m['from'] === 'doctor' ? 'me' : '' }}">
                            <span class="avatar avatar-sm {{ $m['from'] === 'doctor' ? 'tone-teal' : 'tone-blue' }}">{!! $m['from'] === 'doctor' ? '<i class="fa-solid fa-user-doctor"></i>' : 'PS' !!}</span>
                            <div><div class="bubble">{{ $m['text'] }}</div><div class="meta">{{ $m['name'] }} · {{ $m['time'] }}</div></div>
                        </div>
                    @endforeach
                </div>
                <form class="border-top p-4" data-demo="Response sent to the customer." novalidate>
                    <label class="form-label" for="reply">Doctor response</label>
                    <textarea id="reply" class="form-control mb-3" rows="4" placeholder="Write your response to the customer…" required></textarea>
                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <select class="form-select w-auto" aria-label="Update status"><option>Set status: Answered</option><option>In Progress</option><option>Closed</option></select>
                        <button class="btn btn-brand" type="submit"><i class="fa-solid fa-paper-plane"></i> Send response</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-xl-4" data-reveal data-delay="100">
            <div class="panel mb-4">
                <div class="panel-head"><h5>Customer</h5></div>
                <div class="panel-body">
                    <div class="cell-user d-flex align-items-center gap-3 mb-3"><span class="avatar tone-{{ $customer['tone'] ?? 'blue' }}">{{ $customer['initials'] ?? '?' }}</span><div><strong class="d-block text-dark">{{ $ticket['customer'] }}</strong><small class="text-muted-x">{{ $customer['email'] ?? '' }}</small></div></div>
                    <ul class="info-list">
                        <li><span>Mobile</span><strong>{{ $customer['mobile'] ?? '—' }}</strong></li>
                        <li><span>Subscription</span><strong><x-badge :status="$customer['plan'] ?? 'None'" /></strong></li>
                        <li><span>Expiry</span><strong>{{ $customer['expiry'] ?? '—' }}</strong></li>
                    </ul>
                    @if ($customer)<a href="{{ route('admin.customers.show', $customer['id']) }}" class="btn btn-soft w-100 mt-2">View customer</a>@endif
                </div>
            </div>
            <div class="panel">
                <div class="panel-head"><h5>History</h5></div>
                <div class="panel-body">
                    <ul class="timeline">
                        <li class="done"><span class="tl-dot"></span><strong>Request created</strong><span>{{ $ticket['date'] }}, 09:14 AM</span></li>
                        <li class="done"><span class="tl-dot"></span><strong>Assigned to Dr. Ananya Rao</strong><span>{{ $ticket['date'] }}, 10:02 AM</span></li>
                        <li class="{{ in_array($ticket['status'], ['Answered', 'Closed']) ? 'done' : '' }}"><span class="tl-dot"></span><strong>Doctor responded</strong><span>{{ in_array($ticket['status'], ['Answered', 'Closed']) ? $ticket['date'].', 01:40 PM' : 'Pending' }}</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
