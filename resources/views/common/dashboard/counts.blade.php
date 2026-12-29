{{-- Dashboard counts.
     Needs: $followupLinks (today, overdue), $stageLink (closure: slug => url), $linkFilters, $taskSummary,
     $piplines, $todays_followup_count, $overdues_followup_count --}}
@php
    $taskCounts = $taskSummary['counts'];
    $taskLink = fn ($view) => route('task.management', ['view' => $view] + $linkFilters);

    $today = [
        ["Today's follow-ups", $todays_followup_count ?? 0, 'fa-calendar-day', $followupLinks['today'], false],
        ['Overdue follow-ups', $overdues_followup_count ?? 0, 'fa-calendar-xmark', $followupLinks['overdue'], true],
        ['Tasks due today', $taskCounts['today'], 'fa-list-check', $taskLink('today'), false],
        ['Overdue tasks', $taskCounts['overdue'], 'fa-hourglass-end', $taskLink('overdue'), true],
    ];

    // Stages keep the colour set in Lead Pipeline. Stages still on the default
    // black get a colour of their own so they can be told apart.
    $spare = ['#3f7ad6', '#c98a00', '#7a5bd0', '#1a8f9c', '#d9692a', '#b04a8f', '#5b6f8c'];
    $spareIndex = 0;
    $stages = [];
    foreach ($piplines as $pipline) {
        $slug = Str::slug($pipline->pipeline_name);
        $color = strtolower(trim($pipline->color ?? ''));
        if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/', $color) || in_array($color, ['#000', '#000000', '#fff', '#ffffff'], true)) {
            $color = ['deal-done' => '#2c9a5b', 'deal-cancel' => '#c8455a'][$slug]
                ?? $spare[$spareIndex++ % count($spare)];
        }
        $stages[] = [
            'name' => $pipline->pipeline_name,
            'count' => (int) $pipline->status_count,
            'icon' => $pipline->icon ?: '<i class="fa fa-file"></i>',
            'color' => $color,
            'url' => $stageLink($slug),
        ];
    }
    $leadTotal = array_sum(array_column($stages, 'count'));
@endphp

<section class="sxd-today" aria-label="Today">
    @foreach ($today as [$label, $count, $icon, $url, $isLate])
        <a href="{{ $url }}" class="sxd-today-item {{ $isLate && $count > 0 ? 'is-late' : '' }}">
            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
            <span class="sxd-today-count">{{ number_format($count) }}</span>
            <span class="sxd-today-label">{{ $label }}</span>
        </a>
    @endforeach
</section>

<section class="sxd-panel" aria-labelledby="sxd-pipeline-title">
    <div class="sxd-panel-head">
        <h2 id="sxd-pipeline-title">Lead pipeline</h2>
        <span class="sxd-muted">{{ number_format($leadTotal) }} {{ $leadTotal === 1 ? 'lead' : 'leads' }}</span>
    </div>

    @if ($leadTotal > 0)
        <div class="sxd-flow" aria-hidden="true">
            @foreach ($stages as $stage)
                @if ($stage['count'] > 0)
                    <span style="flex-grow: {{ $stage['count'] }}; background: {{ $stage['color'] }}"
                        title="{{ $stage['name'] }}: {{ $stage['count'] }}"></span>
                @endif
            @endforeach
        </div>
    @endif

    <div class="sxd-stages">
        @foreach ($stages as $stage)
            <a href="{{ $stage['url'] }}" class="sxd-stage" style="--stage: {{ $stage['color'] }}">
                <span class="sxd-stage-icon" aria-hidden="true">{!! $stage['icon'] !!}</span>
                <span class="sxd-stage-count">{{ number_format($stage['count']) }}</span>
                <span class="sxd-stage-name">{{ $stage['name'] }}</span>
                <span class="sxd-stage-share">{{ $leadTotal ? round($stage['count'] / $leadTotal * 100) : 0 }}% of leads</span>
            </a>
        @endforeach
    </div>
</section>
