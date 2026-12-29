{{-- Donut of all leads by stage, with conversion and deal value. Needs: $stages, $dealValue --}}
@php
    $leadTotal = array_sum(array_column($stages, 'count'));
    $won = collect($stages)->where('slug', 'deal-done')->sum('count');
    $withLeads = collect($stages)->where('count', '>', 0)->values();
@endphp
<section class="sxd-panel" aria-labelledby="sxd-share-title">
    <div class="sxd-panel-head"><h2 id="sxd-share-title">Leads by stage</h2></div>
    <div class="sxd-donut">
        @if ($leadTotal > 0)
            <canvas id="stageChart" role="img" aria-label="Share of leads in each pipeline stage"></canvas>
        @endif
        <div class="sxd-donut-center"><strong>{{ number_format($leadTotal) }}</strong><span>total leads</span></div>
    </div>
    <dl class="sxd-facts">
        <div>
            <dt>Converted</dt>
            <dd>{{ $leadTotal ? round($won / $leadTotal * 100, 1) : 0 }}%</dd>
        </div>
        <div>
            <dt>Deal value</dt>
            <dd>{{ \App\Support\PipelineStages::rupees($dealValue) }}</dd>
        </div>
    </dl>
</section>
@if ($leadTotal > 0)
<script>
    new Chart(document.getElementById('stageChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($withLeads->pluck('name'), JSON_HEX_TAG) !!},
            datasets: [{
                data: {!! json_encode($withLeads->pluck('count')) !!},
                backgroundColor: {!! json_encode($withLeads->pluck('color')) !!},
                borderWidth: 3, borderColor: '#fff', borderRadius: 6, hoverOffset: 6
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '72%', layout: { padding: 6 }, plugins: { legend: { display: false } } }
    });
</script>
@endif
