@extends('layouts.client')

@section('title', 'Task Management')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}?v=4">

@php
    $otherFilters = array_filter(\Illuminate\Support\Arr::except($filters, 'view'), fn ($value) => filled($value));
@endphp

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid sxd">
            @include('common.alert')

            <div class="sxd-top">
                <h1>{{ $isCompanyAdmin ? 'Task management' : 'My tasks' }}</h1>
                @if ($isCompanyAdmin)
                    <button type="button" class="btn sxd-btn" data-bs-toggle="modal" data-bs-target="#assignTaskModal">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i> Assign task
                    </button>
                @endif
            </div>

            @if ($isCompanyAdmin)
                <form action="{{ route('task.management') }}" method="GET" class="sxd-filters">
                    <input type="hidden" name="view" value="{{ $view }}">
                    <div>
                        <label for="tasks_emp_id">Employee</label>
                        <select name="emp_id" id="tasks_emp_id" class="form-select" onchange="this.form.submit()">
                            <option value="">All employees</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->emp_id }}" {{ (string) ($filters['emp_id'] ?? '') === (string) $employee->emp_id ? 'selected' : '' }}>{{ $employee->emp_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="tasks_from_date">Created from</label>
                        <input type="date" name="from_date" id="tasks_from_date" class="form-control" value="{{ $filters['from_date'] ?? '' }}">
                    </div>
                    <div>
                        <label for="tasks_to_date">Created to</label>
                        <input type="date" name="to_date" id="tasks_to_date" class="form-control" value="{{ $filters['to_date'] ?? '' }}">
                    </div>
                    <div class="sxd-filter-actions">
                        <button type="submit" class="btn sxd-btn-line">Search</button>
                        @if ($otherFilters)
                            <a href="{{ route('task.management', ['view' => $view]) }}" class="btn btn-link">Reset</a>
                        @endif
                    </div>
                </form>
            @endif

            <section class="sxd-panel">
                <nav class="sxd-tabs" aria-label="Task status">
                    @foreach (\App\Models\Task::VIEWS as $key => $label)
                        <a href="{{ route('task.management', ['view' => $key] + $otherFilters) }}" @if ($view === $key) aria-current="page" @endif>
                            {{ $label }} <span>{{ $counts[$key] }}</span>
                        </a>
                    @endforeach
                </nav>

                @forelse ($tasks as $task)
                    @include('common.dashboard.task_row', ['task' => $task, 'isAdmin' => $isCompanyAdmin, 'showDetails' => true])
                @empty
                    <div class="sxd-empty"><p>No tasks here.</p></div>
                @endforelse

                @if ($tasks->hasPages())
                    <div class="mt-3">{{ $tasks->links() }}</div>
                @endif
            </section>
        </div>
    </div>
    @include('common.dashboard.footer')
</div>

@if ($isCompanyAdmin)
    @include('common.dashboard.assign_task_modal', ['assignees' => $employees, 'assignTo' => $filters['emp_id'] ?? null])
@endif
@endsection
