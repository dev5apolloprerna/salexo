{{-- One task. Needs: $task, $isAdmin. Optional: $showDetails (description, creator, delete) --}}
@php
    $showDetails = $showDetails ?? false;
    $isDone = $task->status === 'completed';
    $due = $task->due_date ? \Carbon\Carbon::parse($task->due_date) : null;
    $isLate = !$isDone && $due && $due->lt(today());
    $isToday = !$isDone && $due && $due->isToday();
    $canToggle = $isAdmin || !$isDone;
    $toggleLabel = $isDone ? 'Move back to pending' : 'Mark completed';
@endphp
<article class="sxd-task {{ $isDone ? 'is-done' : '' }}">
    @if ($canToggle)
        <form method="POST" action="{{ route('tasks.toggle', $task->id) }}">
            @csrf
            @method('PATCH')
            <button class="sxd-check" title="{{ $toggleLabel }}" aria-label="{{ $toggleLabel }}: {{ $task->title }}"><i class="fa-solid fa-check" aria-hidden="true"></i></button>
        </form>
    @else
        <span class="sxd-check" aria-label="Completed"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
    @endif

    @if ($isAdmin)
        @include('common.dashboard.avatar', ['id' => $task->assigned_employee_id, 'name' => $task->assignedEmployee->emp_name ?? '?'])
    @endif

    <div class="sxd-task-body">
        <div class="sxd-task-title">{{ $task->title }}</div>
        @if ($showDetails && $task->description)
            <p class="sxd-task-text">{{ $task->description }}</p>
        @endif
        @if ($isAdmin || $showDetails)
            <div class="sxd-muted">
                @if ($isAdmin)
                    {{ $task->assignedEmployee->emp_name ?? 'Unassigned' }}@if ($showDetails), assigned by {{ $task->createdBy->emp_name ?? 'unknown' }}@endif
                @else
                    Assigned by {{ $task->createdBy->emp_name ?? 'unknown' }}
                @endif
            </div>
        @endif
    </div>

    <span class="sxd-due {{ $isLate ? 'is-late' : ($isToday ? 'is-today' : '') }}">
        @if (!$due)
            No due date
        @elseif ($isLate)
            Overdue since {{ $due->format('d M') }}
        @elseif ($isToday)
            Due today
        @else
            Due {{ $due->format($due->isCurrentYear() ? 'd M' : 'd M Y') }}
        @endif
    </span>

    @if ($showDetails && $isAdmin)
        <form method="POST" action="{{ route('tasks.delete', $task->id) }}" onsubmit="return confirm('Delete this task? This cannot be undone.')">
            @csrf
            @method('DELETE')
            <button class="sxd-delete" title="Delete task" aria-label="Delete task: {{ $task->title }}"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
        </form>
    @endif
</article>
