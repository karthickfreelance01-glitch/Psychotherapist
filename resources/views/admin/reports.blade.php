@php $chart = \App\Support\DemoData::revenueChart(); @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Revenue Reports'])
@include('partials.chart-defaults')

@section('content')
    <x-page-head title="Revenue reports" text="Revenue, payment success and subscription trends.">
        <select class="form-select w-auto" aria-label="Report period"><option>Last 6 months</option><option>This year</option><option>Last 30 days</option></select>
        <button class="btn btn-brand" data-toast="Revenue report exported"><i class="fa-solid fa-file-export"></i> Export</button>
    </x-page-head>
    <div class="row g-4 mb-4">
        <div class="col-6 col-xl-3" data-reveal><x-stat-card label="Revenue (6M)" value="₹2,01,098" icon="fa-indian-rupee-sign" tone="blue" trend="+24.6%" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="60"><x-stat-card label="Avg. per month" value="₹33,516" icon="fa-chart-simple" tone="violet" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="120"><x-stat-card label="Payment success" value="96.2%" icon="fa-circle-check" tone="green" trend="+1.1%" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="180"><x-stat-card label="Renewal rate" value="68%" icon="fa-rotate" tone="amber" trend="+5%" /></div>
    </div>
    <div class="row g-4">
        <div class="col-xl-8" data-reveal><div class="panel h-100"><div class="panel-head"><h5>Monthly revenue</h5></div><div class="panel-body"><div style="height:320px"><canvas id="monthChart"></canvas></div></div></div></div>
        <div class="col-xl-4" data-reveal data-delay="100"><div class="panel h-100"><div class="panel-head"><h5>Payment methods</h5></div><div class="panel-body"><div style="height:280px"><canvas id="methodChart"></canvas></div></div></div></div>
        <div class="col-12" data-reveal>
            <div class="panel">
                <div class="panel-head"><h5>Monthly breakdown</h5></div>
                <div class="table-responsive"><table class="table table-x">
                    <thead><tr><th>Month</th><th>New subscriptions</th><th>Revenue</th><th>Failed payments</th><th>Growth</th></tr></thead>
                    <tbody>
                        @foreach ($chart['labels'] as $i => $m)
                            @php $g = $i ? round(($chart['revenue'][$i] - $chart['revenue'][$i - 1]) / $chart['revenue'][$i - 1] * 100, 1) : null; @endphp
                            <tr><td class="fw-semibold text-dark">{{ $m }} 2026</td><td>{{ $chart['subscriptions'][$i] }}</td><td>₹{{ number_format($chart['revenue'][$i]) }}</td><td>{{ [3, 4, 2, 5, 6, 4][$i] }}</td><td>@if ($g === null) — @else <span class="trend {{ $g >= 0 ? 'up' : 'down' }}">{{ $g >= 0 ? '+' : '' }}{{ $g }}%</span>@endif</td></tr>
                        @endforeach
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (() => {
        const ctx = document.getElementById('monthChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: { labels: @json($chart['labels']), datasets: [{ label: 'Revenue', data: @json($chart['revenue']), backgroundColor: areaGradient(ctx, '#3b82f6', '#7c3aed'), borderRadius: 10, barPercentage: .55 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' ' + inr(c.raw) } } }, scales: { x: { grid: { display: false } }, y: { grid: { color: '#eef2f8' }, border: { display: false }, ticks: { callback: (v) => '₹' + v / 1000 + 'k' } } } },
        });
        new Chart(document.getElementById('methodChart'), {
            type: 'doughnut',
            data: { labels: ['UPI', 'Card', 'Net Banking', 'Wallet'], datasets: [{ data: [58, 26, 10, 6], backgroundColor: ['#2563eb', '#7c3aed', '#06b6d4', '#f59e0b'], borderWidth: 0, hoverOffset: 8 }] },
            options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (c) => ' ' + c.label + ': ' + c.raw + '%' } } } },
        });
    })();
</script>
@endpush
