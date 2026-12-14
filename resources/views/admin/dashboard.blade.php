@php
    use App\Support\DemoData;
    $chart = DemoData::revenueChart();
@endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Overview'])
@include('partials.chart-defaults')

@section('content')
    <x-page-head title="Dashboard overview" text="Welcome back, Admin. Here's what's happening with Psychotherapist today.">
        <a href="{{ route('admin.reports') }}" class="btn btn-white"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="{{ route('admin.videos.create') }}" class="btn btn-brand"><i class="fa-solid fa-plus"></i> Upload video</a>
    </x-page-head>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3" data-reveal><x-stat-card label="Total Revenue" value="₹2,01,098" :count="201098" prefix="₹" icon="fa-indian-rupee-sign" tone="blue" trend="+24.6% vs last quarter" /></div>
        <div class="col-sm-6 col-xl-3" data-reveal data-delay="70"><x-stat-card label="Today's Revenue" value="₹2,495" :count="2495" prefix="₹" icon="fa-sun" tone="amber" trend="5 payments today" /></div>
        <div class="col-sm-6 col-xl-3" data-reveal data-delay="140"><x-stat-card label="Monthly Revenue" value="₹34,431" :count="34431" prefix="₹" icon="fa-calendar" tone="violet" trend="Dec 2026 · on track" /></div>
        <div class="col-sm-6 col-xl-3" data-reveal data-delay="210"><x-stat-card label="Total Customers" value="1,284" :count="1284" icon="fa-users" tone="teal" trend="+86 this month" /></div>
    </div>
    <div class="row g-4 mb-4 row-cols-2 row-cols-md-3 row-cols-xl-5">
        <div class="col" data-reveal><x-stat-card label="Active Subscriptions" value="412" :count="412" icon="fa-crown" tone="green" trend="+12%" /></div>
        <div class="col" data-reveal data-delay="60"><x-stat-card label="Expired Subscriptions" value="188" :count="188" icon="fa-hourglass-end" tone="rose" trend="-4%" dir="down" /></div>
        <div class="col" data-reveal data-delay="120"><x-stat-card label="Successful Payments" value="603" :count="603" icon="fa-circle-check" tone="blue" trend="96.2% rate" /></div>
        <div class="col" data-reveal data-delay="180"><x-stat-card label="Failed Payments" value="24" :count="24" icon="fa-circle-xmark" tone="rose" trend="3.8% rate" dir="down" /></div>
        <div class="col" data-reveal data-delay="240"><x-stat-card label="Pending Support" value="3" :count="3" icon="fa-headset" tone="amber" trend="2 high priority" dir="flat" /></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8" data-reveal>
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Revenue &amp; subscriptions</h5><p>Last 6 months</p></div>
                    <div class="tabs-x nav"><button class="nav-link active" type="button">6M</button><button class="nav-link" type="button">12M</button></div>
                </div>
                <div class="panel-body"><div style="height:320px"><canvas id="revChart" aria-label="Revenue chart"></canvas></div></div>
            </div>
        </div>
        <div class="col-xl-4" data-reveal data-delay="100">
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Subscription status</h5><p>All customers</p></div></div>
                <div class="panel-body">
                    <div style="height:220px"><canvas id="subChart" aria-label="Subscription status chart"></canvas></div>
                    <ul class="info-list mt-3">
                        <li><span><i class="fa-solid fa-circle me-2" style="color:#2563eb;font-size:.6rem"></i>Active</span><strong>412</strong></li>
                        <li><span><i class="fa-solid fa-circle me-2" style="color:#f43f5e;font-size:.6rem"></i>Expired</span><strong>188</strong></li>
                        <li><span><i class="fa-solid fa-circle me-2" style="color:#cbd5e1;font-size:.6rem"></i>Never subscribed</span><strong>684</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8" data-reveal>
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Recent payments</h5><p>Live from Razorpay webhooks</p></div><a href="{{ route('admin.payments') }}" class="btn btn-soft btn-sm">View all</a></div>
                <div class="table-responsive">
                    <table class="table table-x">
                        <thead><tr><th>Customer</th><th>Payment ID</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach (array_slice(DemoData::payments(), 0, 6) as $p)
                                <tr>
                                    <td><div class="cell-user"><span class="avatar avatar-sm tone-blue">{{ collect(explode(' ', $p['customer']))->map(fn ($w) => $w[0])->join('') }}</span><div><strong>{{ $p['customer'] }}</strong><small>{{ $p['method'] }}</small></div></div></td>
                                    <td><span class="mono">{{ $p['payment'] }}</span></td>
                                    <td class="fw-semibold text-dark">₹{{ $p['amount'] }}</td>
                                    <td>{{ $p['date'] }}</td>
                                    <td><x-badge :status="$p['status']" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-4" data-reveal data-delay="100">
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Pending support</h5><p>Awaiting doctor response</p></div><a href="{{ route('admin.support') }}" class="btn btn-soft btn-sm">Open</a></div>
                <div class="panel-body pt-2">
                    @foreach (array_filter(DemoData::tickets(), fn ($t) => $t['status'] !== 'Answered' && $t['status'] !== 'Closed') as $t)
                        <a href="{{ route('admin.support.show', $t['id']) }}" class="d-flex gap-3 py-3 border-bottom text-reset">
                            <span class="icon-soft tone-{{ $t['priority'] === 'High' ? 'rose' : 'amber' }}"><i class="fa-solid fa-comment-medical"></i></span>
                            <div class="min-w-0 flex-grow-1"><strong class="d-block text-dark text-truncate" style="font-size:.9rem">{{ $t['subject'] }}</strong><small class="text-muted-x">{{ $t['customer'] }} · {{ $t['date'] }}</small></div>
                            <x-badge :status="$t['priority']" />
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (() => {
        const rev = document.getElementById('revChart').getContext('2d');
        new Chart(rev, {
            data: {
                labels: @json($chart['labels']),
                datasets: [
                    { type: 'line', label: 'Revenue', data: @json($chart['revenue']), borderColor: '#2563eb', borderWidth: 3, tension: .4, fill: true, backgroundColor: areaGradient(rev, 'rgba(37,99,235,.28)', 'rgba(37,99,235,0)'), pointBackgroundColor: '#fff', pointBorderColor: '#2563eb', pointBorderWidth: 2, pointRadius: 4, yAxisID: 'y' },
                    { type: 'bar', label: 'New subscriptions', data: @json($chart['subscriptions']), backgroundColor: 'rgba(124,58,237,.22)', hoverBackgroundColor: 'rgba(124,58,237,.5)', borderRadius: 8, barPercentage: .5, yAxisID: 'y1' },
                ],
            },
            options: {
                maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'top', align: 'end' }, tooltip: { callbacks: { label: (c) => c.dataset.yAxisID === 'y' ? ' Revenue: ' + inr(c.raw) : ' Subscriptions: ' + c.raw } } },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: '#eef2f8' }, border: { display: false }, ticks: { callback: (v) => '₹' + v / 1000 + 'k' } },
                    y1: { position: 'right', grid: { display: false }, border: { display: false } },
                },
            },
        });
        new Chart(document.getElementById('subChart'), {
            type: 'doughnut',
            data: { labels: ['Active', 'Expired', 'Never subscribed'], datasets: [{ data: [412, 188, 684], backgroundColor: ['#2563eb', '#f43f5e', '#e2e8f0'], borderWidth: 0, hoverOffset: 8 }] },
            options: { maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false } } },
        });
    })();
</script>
@endpush
