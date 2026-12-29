{{-- One card per pipeline stage. Needs: $stages (PipelineStages::build) --}}
@php $columns = count($stages) <= 10 ? max(4, count($stages)) : min(10, (int) ceil(count($stages) / 2)); @endphp
<section class="sxd-stages {{ $columns > 7 ? 'is-many' : '' }}" style="--columns: {{ $columns }}" aria-label="Lead pipeline">
    @foreach ($stages as $stage)
        <a href="{{ $stage['url'] }}" class="sxd-stage {{ $stage['darkText'] ? 'is-light' : '' }}" style="--stage: {{ $stage['color'] }}; --shade: {{ $stage['shade'] }}">
            <span class="sxd-stage-icon" aria-hidden="true">{!! $stage['icon'] !!}</span>
            <span class="sxd-stage-count">{{ number_format($stage['count']) }}</span>
            <span class="sxd-stage-name">{!! str_replace('/', '/<wbr>', e($stage['name'])) !!}</span>
            <span class="sxd-stage-track" aria-hidden="true"><span style="width: {{ $stage['share'] }}%"></span></span>
            <span class="sxd-stage-share">{{ $stage['share'] }}% of leads</span>
        </a>
    @endforeach
</section>
