@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}?v=6">

@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $cards = [
        ['Active companies', $activeCompaniesCount, 'fa-building-circle-check', 'is-teal', route('company-client.index')],
        ['Ending in 30 days', $endingSoonCount, 'fa-hourglass-half', 'is-amber', '#ending-soon'],
        ['Expired subscriptions', $expiredCompaniesCount, 'fa-calendar-xmark', 'is-red', route('reports.subscription.expired')],
        ['Joining requests', $joiningRequestsCount, 'fa-user-plus', 'is-blue', route('joining_requests.index')],
    ];
@endphp

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid sxd">
            @include('common.alert')

            <section class="sxd-hero">
                <svg class="sxd-hero-art" viewBox="0 0 700 260" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 260 C120 245 150 150 260 160 S400 190 470 105 S610 60 700 15 V260 H0Z" fill="#5fa0e8" opacity=".13"/>
                    <path d="M0 260 C120 245 150 150 260 160 S400 190 470 105 S610 60 700 15" fill="none" stroke="#8fc2f5" stroke-width="2.5" vector-effect="non-scaling-stroke" opacity=".55"/>
                </svg>
                <div class="sxd-hero-top">
                    <div>
                        <h1>{{ $greeting }}, {{ auth()->user()->first_name }}</h1>
                        <p>{{ now()->format('l, j F Y') }}</p>
                    </div>
                    <a href="{{ route('company-client.create') }}" class="btn sxd-btn-hero"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add company</a>
                </div>
                <div class="sxd-today">
                    @foreach ($cards as [$label, $count, $icon, $tone, $url])
                        <a class="sxd-today-item" href="{{ $url }}">
                            <span class="sxd-today-icon {{ $tone }}"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                            <span>
                                <span class="sxd-today-count">{{ $count }}</span>
                                <span class="sxd-today-label">{{ $label }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>

            <div class="row">
                <div class="col-xl-8">
                    <section class="sxd-panel card" id="ending-soon">
                        <div class="sxd-panel-head">
                            <h2>Subscriptions ending in 30 days</h2>
                            <a href="{{ route('company-client.index') }}">All companies</a>
                        </div>
                        @if ($endingSoon->isEmpty())
                            <p class="sxd-muted">No subscription ends in the next 30 days.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th>Company</th>
                                            <th>Contact person</th>
                                            <th>Mobile</th>
                                            <th>End date</th>
                                            <th>Time left</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($endingSoon as $company)
                                            @php $days = (int) today()->diffInDays(\Carbon\Carbon::parse($company->subscription_end_date)->startOfDay(), false); @endphp
                                            <tr>
                                                <td>{{ $company->company_name }}</td>
                                                <td>{{ $company->contact_person_name }}</td>
                                                <td>{{ $company->mobile }}</td>
                                                <td>{{ date('d-m-Y', strtotime($company->subscription_end_date)) }}</td>
                                                <td>
                                                    <span class="sx-stage" style="--stage: {{ $days <= 7 ? '#c4445a' : '#e0a100' }}">{{ $days === 0 ? 'Ends today' : $days . ' ' . Str::plural('day', $days) }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('company-client.edit', $company->company_id) }}" title="Edit"><i class="fa fa-edit"></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>
                </div>
                <div class="col-xl-4">
                    <section class="sxd-panel">
                        <div class="sxd-panel-head">
                            <h2>Recently expired</h2>
                            <a href="{{ route('reports.subscription.expired') }}">View all</a>
                        </div>
                        @forelse ($expiredCompanies as $company)
                            @php $ago = \App\Support\SubscriptionAlert::daysSinceExpiry($company->subscription_end_date); @endphp
                            <a class="sx-list-row" href="{{ route('company-client.edit', $company->company_id) }}">
                                <span>{{ $company->company_name }}</span>
                                <span class="sxd-late">{{ $ago }} {{ Str::plural('day', $ago) }} ago</span>
                            </a>
                        @empty
                            <p class="sxd-muted">No expired subscriptions.</p>
                        @endforelse
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
