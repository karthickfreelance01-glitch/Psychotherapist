@php
    use App\Support\DemoData;
    $ticket = collect(DemoData::tickets())->firstWhere('id', $id) ?? DemoData::tickets()[0];
@endphp
@extends('layouts.dashboard', ['title' => $ticket['subject']])

@section('content')
    <x-page-head :title="$ticket['subject']" :back-url="route('customer.support')" back-label="Doctor Support" :crumb="$ticket['id']">
        <x-badge :status="$ticket['status']" />
    </x-page-head>
    <div class="row g-4">
        <div class="col-lg-8" data-reveal>
            <div class="panel">
                <div class="panel-body thread">
                    @foreach (DemoData::thread() as $m)
                        <div class="msg {{ $m['from'] === 'customer' ? 'me' : '' }}">
                            <span class="avatar avatar-sm {{ $m['from'] === 'customer' ? 'tone-blue' : 'tone-teal' }}">{!! $m['from'] === 'customer' ? 'PS' : '<i class="fa-solid fa-user-doctor"></i>' !!}</span>
                            <div><div class="bubble">{{ $m['text'] }}</div><div class="meta">{{ $m['name'] }} · {{ $m['time'] }}</div></div>
                        </div>
                    @endforeach
                </div>
                <form class="panel-head border-top border-bottom-0" data-demo="Reply sent to the doctor." novalidate>
                    <div class="d-flex gap-2 w-100">
                        <input class="form-control" placeholder="Write a reply…" required>
                        <button class="btn btn-brand" type="submit" aria-label="Send reply"><i class="fa-solid fa-paper-plane"></i></button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-4" data-reveal data-delay="100">
            <div class="panel">
                <div class="panel-head"><h5>Request details</h5></div>
                <div class="panel-body">
                    <ul class="info-list">
                        <li><span>Request ID</span><strong class="mono">{{ $ticket['id'] }}</strong></li>
                        <li><span>Category</span><strong>{{ $ticket['category'] }}</strong></li>
                        <li><span>Priority</span><strong>{{ $ticket['priority'] }}</strong></li>
                        <li><span>Created</span><strong>{{ $ticket['date'] }}</strong></li>
                    </ul>
                    <h6 class="mt-4 mb-3">Status tracking</h6>
                    <ul class="timeline">
                        <li class="done"><span class="tl-dot"></span><strong>Request submitted</strong><span>12 Dec, 09:14 AM</span></li>
                        <li class="done"><span class="tl-dot"></span><strong>Assigned to Dr. Ananya Rao</strong><span>12 Dec, 10:02 AM</span></li>
                        <li class="done"><span class="tl-dot"></span><strong>Doctor responded</strong><span>12 Dec, 01:40 PM</span></li>
                        <li><span class="tl-dot"></span><strong>Closed</strong><span>Pending your confirmation</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
