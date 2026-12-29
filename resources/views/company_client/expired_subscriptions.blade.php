@extends('layouts.client')
@section('title', 'Expired Subscriptions')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="card">
                    <div class="d-flex justify-content-between align-items-center card-header">
                        <h5 class="card-title mb-0">Expired Subscriptions</h5>
                        <a href="{{ $dashboardUrl }}" class="btn btn-sm btn-primary shadow-sm">Back</a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Company Name</th>
                                        <th>Expiry Date</th>
                                        <th>Days Since Expiry</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($companies as $index => $company)
                                        <tr>
                                            <td>{{ $companies->firstItem() + $index }}</td>
                                            <td>{{ $company->company_name }}</td>
                                            <td>{{ \Carbon\Carbon::parse($company->subscription_end_date)->format('d-m-Y') }}</td>
                                            <td>{{ \App\Support\SubscriptionAlert::daysSinceExpiry($company->subscription_end_date) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">No records found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $companies->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
