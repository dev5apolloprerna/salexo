@extends('layouts.client')

@section('title', 'Dashboard')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}?v=4">

@php
    // Every card opens its list with the same filters that produced the count.
    $linkFilters = array_filter([
        'emp_id' => $filterEmpId,
        'from_date' => $fromDate,
        'to_date' => $toDate,
    ], fn ($value) => filled($value));

    $stages = \App\Support\PipelineStages::build(
        $piplines,
        fn ($slug) => route('clients.new_lead', ['status' => $slug] + $linkFilters)
    );
@endphp

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid sxd">
            @include('common.alert')
            @include('common.subscription_warning')

            @include('common.dashboard.hero', [
                'followupLinks' => [
                    'today' => route('clients.todays_followup', $linkFilters),
                    'overdue' => route('clients.over_due_followup', $linkFilters),
                ],
            ])

            <form action="{{ route('userhome') }}" method="GET" class="sxd-filters">
                <div>
                    <label for="dashboard_emp_id">Employee</label>
                    <select name="emp_id" id="dashboard_emp_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All employees</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->emp_id }}" {{ (string) ($filterEmpId ?? '') === (string) $employee->emp_id ? 'selected' : '' }}>{{ $employee->emp_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="dashboard_from_date">From date</label>
                    <input type="date" name="from_date" id="dashboard_from_date" class="form-control" value="{{ $fromDate ?? '' }}">
                </div>
                <div>
                    <label for="dashboard_to_date">To date</label>
                    <input type="date" name="to_date" id="dashboard_to_date" class="form-control" value="{{ $toDate ?? '' }}">
                </div>
                <div class="sxd-filter-actions">
                    <button type="submit" class="btn sxd-btn-line">Search</button>
                    @if ($linkFilters)
                        <a href="{{ route('userhome') }}" class="btn btn-link">Reset</a>
                    @endif
                </div>
            </form>

            @include('common.dashboard.stages')

            <div class="sxd-split">
                @include('common.dashboard.lead_chart')
                @include('common.dashboard.lead_share')
            </div>

            @include('common.dashboard.tasks')

            <div class="sxd-halves">
                @include('common.dashboard.leaderboard', [
                    'boardId' => 'performers',
                    'title' => 'Top performers',
                    'note' => $topPerformerPeriodLabel,
                    'empty' => 'No deals closed in this period.',
                    'people' => true,
                    'rows' => $topPerformers->map(fn ($row) => [
                        'id' => $row->emp_id, 'name' => $row->emp_name, 'count' => $row->deals_closed, 'value' => $row->total_value,
                    ]),
                ])
                @include('common.dashboard.leaderboard', [
                    'boardId' => 'products',
                    'title' => 'Top selling products',
                    'note' => null,
                    'empty' => 'No completed deals found.',
                    'people' => false,
                    'rows' => $topProducts->map(fn ($row) => [
                        'id' => null, 'name' => $row->service_name ?? 'N/A', 'count' => $row->quantity, 'value' => $row->total_value,
                    ]),
                ])
            </div>
        </div>
    </div>
    @include('common.dashboard.footer')
</div>

@include('common.dashboard.assign_task_modal', ['assignees' => $taskSummary['assignees'], 'assignTo' => $filterEmpId])
@endsection
