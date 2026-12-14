@push('vendor')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush
@push('scripts')
<script>
    Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
    Chart.defaults.color = '#64748b';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.boxWidth = 8;
    Chart.defaults.plugins.tooltip.backgroundColor = '#0b1f4d';
    Chart.defaults.plugins.tooltip.padding = 12;
    Chart.defaults.plugins.tooltip.cornerRadius = 10;
    Chart.defaults.plugins.tooltip.titleFont = { family: 'Plus Jakarta Sans', weight: '700' };
    window.inr = (v) => '₹' + Number(v).toLocaleString('en-IN');
    window.areaGradient = (ctx, c1, c2) => {
        const g = ctx.createLinearGradient(0, 0, 0, ctx.canvas.clientHeight || 300);
        g.addColorStop(0, c1); g.addColorStop(1, c2); return g;
    };
</script>
@endpush
