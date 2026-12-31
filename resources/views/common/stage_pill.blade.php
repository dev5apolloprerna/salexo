{{-- Lead stage label in the colour used on the dashboard. Needs: $name --}}
@if (filled($name ?? null))
    <span class="sx-stage" style="--stage: {{ \App\Support\PipelineStages::colorOf($name) }}">{{ $name }}</span>
@else
    -
@endif
