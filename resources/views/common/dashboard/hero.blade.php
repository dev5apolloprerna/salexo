{{-- Welcome banner with the counts that need action today.
     Needs: $followupLinks (today, overdue), $linkFilters, $taskSummary, $todays_followup_count, $overdues_followup_count --}}
@php
    $taskCounts = $taskSummary['counts'];
    $taskLink = fn ($view) => route('task.management', ['view' => $view] + $linkFilters);
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    $today = [
        ["Today's follow-ups", $todays_followup_count ?? 0, 'fa-phone-volume', $followupLinks['today'], 'is-blue'],
        ['Overdue follow-ups', $overdues_followup_count ?? 0, 'fa-calendar-xmark', $followupLinks['overdue'], 'is-red'],
        ['Tasks due today', $taskCounts['today'], 'fa-list-check', $taskLink('today'), 'is-teal'],
        ['Overdue tasks', $taskCounts['overdue'], 'fa-hourglass-end', $taskLink('overdue'), 'is-amber'],
    ];
@endphp

<section class="sxd-hero">
    <svg class="sxd-hero-art" viewBox="0 0 700 260" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 260 C120 245 150 150 260 160 S400 190 470 105 S610 60 700 15 V260 H0Z" fill="#5fa0e8" opacity=".13"/>
        <path d="M60 260 C190 250 240 190 340 200 S500 150 560 130 S660 100 700 70 V260 H60Z" fill="#5fa0e8" opacity=".13"/>
        <path d="M0 260 C120 245 150 150 260 160 S400 190 470 105 S610 60 700 15" fill="none" stroke="#8fc2f5" stroke-width="2.5" vector-effect="non-scaling-stroke" opacity=".55"/>
    </svg>

    <div class="sxd-hero-top">
        <div>
            <h1>{{ $greeting }}, {{ Auth::guard('web_employees')->user()->emp_name }}</h1>
            <p>{{ now()->format('l, d F Y') }}</p>
        </div>
        @if ($taskSummary['isAdmin'])
            <button type="button" class="btn sxd-btn-hero" data-bs-toggle="modal" data-bs-target="#assignTaskModal">
                <i class="fa-solid fa-plus" aria-hidden="true"></i> Assign task
            </button>
        @endif
    </div>

    <div class="sxd-today">
        @foreach ($today as [$label, $count, $icon, $url, $tone])
            <a href="{{ $url }}" class="sxd-today-item {{ $tone }}">
                <span class="sxd-today-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                <span>
                    <span class="sxd-today-count">{{ number_format($count) }}</span>
                    <span class="sxd-today-label">{{ $label }}</span>
                </span>
            </a>
        @endforeach
    </div>
</section>
