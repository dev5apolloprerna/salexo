{{-- Task panel. Needs: $taskSummary, $linkFilters --}}
@php
    $counts = $taskSummary['counts'];
    $isAdmin = $taskSummary['isAdmin'];
    $donePercent = $counts['all'] ? round($counts['completed'] / $counts['all'] * 100) : 0;
    $busiest = max(1, (int) $taskSummary['workload']->max('open_total'));
@endphp

@if ($isAdmin)<div class="sxd-split">@endif
    <section class="sxd-panel" aria-labelledby="sxd-tasks-title">
        <div class="sxd-panel-head">
            <h2 id="sxd-tasks-title">{{ $isAdmin ? 'Assigned tasks' : 'My tasks' }}</h2>
            <a href="{{ route('task.management', ['view' => 'open'] + $linkFilters) }}">View all pending ({{ $counts['open'] }})</a>
        </div>

        @if ($counts['all'] > 0)
            <div class="sxd-progress">
                <div class="sxd-progress-track" role="progressbar" aria-label="Tasks completed"
                    aria-valuenow="{{ $donePercent }}" aria-valuemin="0" aria-valuemax="100">
                    <span style="width: {{ $donePercent }}%"></span>
                </div>
                <a href="{{ route('task.management', ['view' => 'completed'] + $linkFilters) }}">{{ $counts['completed'] }} of {{ $counts['all'] }} completed</a>
            </div>
        @endif

        @forelse ($taskSummary['openTasks'] as $task)
            @include('common.dashboard.task_row', ['task' => $task, 'isAdmin' => $isAdmin])
        @empty
            <div class="sxd-empty">
                <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
                <p>{{ $isAdmin ? 'No pending tasks. Assign one to get started.' : 'You have no pending tasks.' }}</p>
                @if ($isAdmin)
                    <button type="button" class="btn sxd-btn" data-bs-toggle="modal" data-bs-target="#assignTaskModal">Assign task</button>
                @endif
            </div>
        @endforelse
    </section>

    @if ($isAdmin)
        <section class="sxd-panel" aria-labelledby="sxd-load-title">
            <div class="sxd-panel-head">
                <h2 id="sxd-load-title">Pending by employee</h2>
            </div>
            @forelse ($taskSummary['workload'] as $person)
                <a class="sxd-load" href="{{ route('task.management', ['view' => 'open', 'emp_id' => $person->emp_id] + $linkFilters) }}">
                    @include('common.dashboard.avatar', ['id' => $person->emp_id, 'name' => $person->emp_name])
                    <span class="sxd-load-name">{{ $person->emp_name }}</span>
                    <span class="sxd-load-count">{{ $person->open_total }}@if ($person->overdue_total > 0)<span class="sxd-late">, {{ $person->overdue_total }} overdue</span>@endif</span>
                    <span class="sxd-load-track" aria-hidden="true">
                        <span class="is-late" style="width: {{ $person->overdue_total / $busiest * 100 }}%"></span>
                        <span style="width: {{ ($person->open_total - $person->overdue_total) / $busiest * 100 }}%"></span>
                    </span>
                </a>
            @empty
                <div class="sxd-empty"><i class="fa-solid fa-user-check" aria-hidden="true"></i><p>Nobody has pending tasks.</p></div>
            @endforelse
        </section>
    @endif
@if ($isAdmin)</div>@endif
