@extends('layouts.app')
@section('title', 'Joining Requests')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('common.alert')

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Add Company Client</h5>
                    <a href="#requests" class="btn btn-sm btn-secondary">See all requests ({{ $datas->total() }})</a>
                </div>
                <div class="card-body">
                    @include('request_for_joining._form', ['submitLabel' => 'Save'])
                </div>
            </div>

            <div class="card" id="requests">
                <div class="card-header">
                    <h5 class="card-title mb-0">Joining Requests</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>Sr No</th>
                                    <th>Company</th>
                                    <th>Contact</th>
                                    <th>City</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Start date</th>
                                    <th>End date</th>
                                    <th>Received</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($datas as $index => $row)
                                    <tr>
                                        <td>{{ $datas->firstItem() + $index }}</td>
                                        <td>{{ $row->company_name }} @if ($row->GST)<span class="sx-sub-line">GST {{ $row->GST }}</span>@endif</td>
                                        <td>{{ $row->contact_person_name }}
                                            <span class="sx-sub-line">{{ $row->email }}</span>
                                            <span class="sx-sub-line">{{ $row->mobile }}</span>
                                        </td>
                                        <td>{{ $row->city }}<span class="sx-sub-line">{{ $row->state->stateName ?? '' }}</span></td>
                                        <td>{{ $row->plan->plan_name ?? '-' }}<span class="sx-sub-line">{{ $row->plan_days }} days</span></td>
                                        <td class="sx-nowrap">₹ {{ $row->plan_amount }}</td>
                                        <td>{{ date('d-m-Y', strtotime($row->subscription_start_date)) }}</td>
                                        <td>{{ date('d-m-Y', strtotime($row->subscription_end_date)) }}</td>
                                        <td>{{ date('d-m-Y', strtotime($row->created_at)) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9">No joining requests yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $datas->fragment('requests')->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
