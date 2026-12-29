@extends('layouts.client')

@section('title', 'Dashboard')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}?v=4">

@php
    $linkFilters = [];
    $stages = \App\Support\PipelineStages::build($piplines, fn ($slug) => route('employee.status', $slug));
@endphp

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid sxd">
            @include('common.alert')
            @include('common.subscription_warning')

            @include('common.dashboard.hero', [
                'followupLinks' => [
                    'today' => route('employee.todays_followup'),
                    'overdue' => route('employee.over_due_followup'),
                ],
            ])

            @include('common.dashboard.stages')

            <div class="sxd-split">
                @include('common.dashboard.lead_chart')
                @include('common.dashboard.lead_share')
            </div>

            <div class="sxd-halves">
                @include('common.dashboard.tasks')
                @include('common.dashboard.leaderboard', [
                    'boardId' => 'products',
                    'title' => 'Top selling products',
                    'note' => null,
                    'empty' => 'No completed deals found.',
                    'people' => false,
                    'rows' => $topProducts->sortByDesc('total_value')->values()->map(fn ($row) => [
                        'id' => null, 'name' => $row->service_name ?? 'N/A', 'count' => $row->quantity, 'value' => $row->total_value,
                    ]),
                ])
            </div>
        </div>
    </div>
    @include('common.dashboard.footer')
</div>
@endsection
